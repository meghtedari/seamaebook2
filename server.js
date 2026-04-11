require('dotenv').config();
const express = require('express');
const cors = require('cors');
const path = require('path');
const fs = require('fs');
const nodemailer = require('nodemailer');
const Database = require('better-sqlite3');

const app = express();
const PORT = process.env.PORT || 3000;

// Ensure data directory exists
const dataDir = path.join(__dirname, 'data');
if (!fs.existsSync(dataDir)) fs.mkdirSync(dataDir);

// Database setup
const db = new Database(path.join(dataDir, 'emails.db'));
db.exec(`
  CREATE TABLE IF NOT EXISTS subscribers (
    id        INTEGER PRIMARY KEY AUTOINCREMENT,
    name      TEXT NOT NULL,
    email     TEXT NOT NULL UNIQUE,
    source    TEXT DEFAULT 'website',
    created_at TEXT DEFAULT (datetime('now'))
  )
`);

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.static(path.join(__dirname, 'public')));

// ── API: Register subscriber ─────────────────────────────────────────────────
app.post('/api/register', async (req, res) => {
  const { name, email } = req.body;

  if (!name || !email) {
    return res.status(400).json({ error: 'Name and email are required.' });
  }

  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    return res.status(400).json({ error: 'Please enter a valid email address.' });
  }

  // Save to database
  try {
    const insert = db.prepare(
      'INSERT INTO subscribers (name, email) VALUES (?, ?)'
    );
    insert.run(name.trim(), email.trim().toLowerCase());
  } catch (err) {
    if (err.message.includes('UNIQUE constraint failed')) {
      return res.status(409).json({ error: 'This email is already registered.' });
    }
    console.error('DB error:', err);
    return res.status(500).json({ error: 'Database error. Please try again.' });
  }

  // Send confirmation email (best-effort — won't fail the response if env not set)
  if (process.env.MAIL_USER && process.env.MAIL_PASS) {
    try {
      const transporter = nodemailer.createTransport({
        host: process.env.MAIL_HOST || 'smtp.gmail.com',
        port: parseInt(process.env.MAIL_PORT || '587'),
        secure: false,
        auth: {
          user: process.env.MAIL_USER,
          pass: process.env.MAIL_PASS,
        },
      });

      const pdfUrl = process.env.PDF_URL || '#';

      await transporter.sendMail({
        from: process.env.MAIL_FROM || process.env.MAIL_USER,
        to: email,
        subject: '🌟 Your Free PDF: Tips to Prevent Teenage Depression',
        html: `
          <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#333">
            <div style="background:linear-gradient(135deg,#6b21a8,#9333ea);padding:30px;text-align:center;border-radius:12px 12px 0 0">
              <h1 style="color:#fff;margin:0;font-size:24px">Mama-doc's Guide</h1>
              <p style="color:#e9d5ff;margin:6px 0 0">to Preventing Teenage Depression</p>
            </div>
            <div style="padding:30px;background:#fff;border:1px solid #e9d5ff;border-top:none;border-radius:0 0 12px 12px">
              <p>Hi <strong>${name}</strong>,</p>
              <p>Thank you for registering! Dr. Seamae Erfani is excited to share these evidence-based tips with you.</p>
              <div style="text-align:center;margin:30px 0">
                <a href="${pdfUrl}"
                   style="background:#7c3aed;color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-size:16px;font-weight:bold">
                  Download Your Free PDF ↓
                </a>
              </div>
              <p style="font-size:13px;color:#6b7280">
                If the button doesn't work, copy this link: <a href="${pdfUrl}">${pdfUrl}</a>
              </p>
              <hr style="border:none;border-top:1px solid #f3e8ff;margin:24px 0">
              <p style="font-size:13px;color:#9ca3af">
                You're receiving this because you registered at mamadoc-guide.com.<br>
                Dr. Seamae Erfani, MD — Pediatrician
              </p>
            </div>
          </div>
        `,
      });
    } catch (mailErr) {
      console.error('Mail error (non-fatal):', mailErr.message);
    }
  }

  return res.json({
    success: true,
    message: 'Registration successful!',
    pdfUrl: process.env.PDF_URL || null,
  });
});

// ── API: Admin — list subscribers (protect with a query token in production) ─
app.get('/api/subscribers', (req, res) => {
  const token = req.query.token;
  if (!process.env.ADMIN_TOKEN || token !== process.env.ADMIN_TOKEN) {
    return res.status(401).json({ error: 'Unauthorized' });
  }
  const rows = db.prepare('SELECT id, name, email, source, created_at FROM subscribers ORDER BY created_at DESC').all();
  res.json(rows);
});

// ── API: Admin — export CSV ───────────────────────────────────────────────────
app.get('/api/subscribers/export', (req, res) => {
  const token = req.query.token;
  if (!process.env.ADMIN_TOKEN || token !== process.env.ADMIN_TOKEN) {
    return res.status(401).json({ error: 'Unauthorized' });
  }
  const rows = db.prepare('SELECT id, name, email, source, created_at FROM subscribers ORDER BY created_at DESC').all();
  const csv = ['id,name,email,source,created_at',
    ...rows.map(r => `${r.id},"${r.name}","${r.email}","${r.source}","${r.created_at}"`)
  ].join('\n');
  res.setHeader('Content-Type', 'text/csv');
  res.setHeader('Content-Disposition', 'attachment; filename="subscribers.csv"');
  res.send(csv);
});

// Fallback — serve index.html
app.get('*', (req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

app.listen(PORT, () => {
  console.log(`Server running on http://localhost:${PORT}`);
});
