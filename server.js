require('dotenv').config();
const express   = require('express');
const cors      = require('cors');
const path      = require('path');
const fs        = require('fs');
const nodemailer = require('nodemailer');

const app  = express();
const PORT = process.env.PORT || 3000;

// ── Data store (JSON file) ────────────────────────────────────────────────────
const dataDir = path.join(__dirname, 'data');
if (!fs.existsSync(dataDir)) fs.mkdirSync(dataDir, { recursive: true });

const DB_PATH = path.join(dataDir, 'subscribers.json');

function readDB() {
  if (!fs.existsSync(DB_PATH)) return [];
  try { return JSON.parse(fs.readFileSync(DB_PATH, 'utf8')); }
  catch { return []; }
}

function writeDB(rows) {
  fs.writeFileSync(DB_PATH, JSON.stringify(rows, null, 2), 'utf8');
}

// ── Middleware ────────────────────────────────────────────────────────────────
app.use(cors());
app.use(express.json());
app.use(express.static(path.join(__dirname, 'public')));

// ── API: Register subscriber ──────────────────────────────────────────────────
app.post('/api/register', async (req, res) => {
  const { name, email } = req.body;

  if (!name || !email) {
    return res.status(400).json({ error: 'Name and email are required.' });
  }
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailRegex.test(email)) {
    return res.status(400).json({ error: 'Please enter a valid email address.' });
  }

  const cleanEmail = email.trim().toLowerCase();
  const cleanName  = name.trim();

  const rows = readDB();
  if (rows.find(r => r.email === cleanEmail)) {
    return res.status(409).json({ error: 'This email is already registered.' });
  }

  const record = {
    id:         rows.length + 1,
    name:       cleanName,
    email:      cleanEmail,
    source:     'website',
    created_at: new Date().toISOString(),
  };
  rows.push(record);
  writeDB(rows);

  // Send emails (best-effort) — only runs when MAIL_PASS is set in environment
  if (process.env.MAIL_PASS) {
    try {
      const transporter = nodemailer.createTransport({
        host:   process.env.MAIL_HOST || 'mail.mamadoc.net',
        port:   parseInt(process.env.MAIL_PORT || '465'),
        secure: true,   // SSL on port 465
        auth: {
          user: 'mamadoc@mamadoc.net',
          pass: process.env.MAIL_PASS,
        },
      });

      const pdfUrl = process.env.PDF_URL || '#';

      await transporter.sendMail({
        from:    '"Dr. Seamae Erfani" <mamadoc@mamadoc.net>',
        to:      cleanEmail,
        subject: '🌟 Your Free PDF: Tips to Prevent Teenage Depression',
        html: `
          <div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;color:#333">
            <div style="background:linear-gradient(135deg,#6b21a8,#9333ea);padding:30px;text-align:center;border-radius:12px 12px 0 0">
              <h1 style="color:#fff;margin:0;font-size:24px">Mama-doc's Guide</h1>
              <p style="color:#e9d5ff;margin:6px 0 0">to Preventing Teenage Depression</p>
            </div>
            <div style="padding:30px;background:#fff;border:1px solid #e9d5ff;border-top:none;border-radius:0 0 12px 12px">
              <p>Hi <strong>${cleanName}</strong>,</p>
              <p>Thank you for registering! Dr. Seamae Erfani is delighted to share these evidence-based tips with you.</p>
              <div style="text-align:center;margin:30px 0">
                <a href="${pdfUrl}"
                   style="background:#7c3aed;color:#fff;padding:14px 32px;border-radius:8px;text-decoration:none;font-size:16px;font-weight:bold">
                  Download Your Free PDF ↓
                </a>
              </div>
              <p style="font-size:13px;color:#6b7280">
                If the button doesn't work, copy this link:<br>
                <a href="${pdfUrl}">${pdfUrl}</a>
              </p>
              <hr style="border:none;border-top:1px solid #f3e8ff;margin:24px 0">
              <p style="font-size:13px;color:#9ca3af">
                You're receiving this because you registered at our website.<br>
                — Dr. Seamae Erfani, MD | Pediatrician
              </p>
            </div>
          </div>
        `,
      });
      // Notify Dr. Erfani of the new registration
      await transporter.sendMail({
        from:    '"Dr. Seamae Erfani" <mamadoc@mamadoc.net>',
        to:      'mamadoc@mamadoc.net',
        subject: `📬 New Registration: ${cleanName}`,
        html: `
          <div style="font-family:Arial,sans-serif;max-width:500px;margin:auto;color:#333">
            <div style="background:linear-gradient(135deg,#4f3a8e,#7759b8);padding:24px;text-align:center;border-radius:12px 12px 0 0">
              <h2 style="color:#fff;margin:0;font-size:20px">New Website Registration</h2>
              <p style="color:#e2d9f3;margin:6px 0 0;font-size:13px">Mama-doc's Guide</p>
            </div>
            <div style="padding:28px;background:#fff;border:1px solid #e2d9f3;border-top:none;border-radius:0 0 12px 12px">
              <table style="width:100%;border-collapse:collapse">
                <tr>
                  <td style="padding:10px 0;color:#6e6494;font-size:13px;width:40%">Name</td>
                  <td style="padding:10px 0;font-weight:600;font-size:15px">${cleanName}</td>
                </tr>
                <tr style="border-top:1px solid #f0ebff">
                  <td style="padding:10px 0;color:#6e6494;font-size:13px">Email</td>
                  <td style="padding:10px 0;font-weight:600;font-size:15px">
                    <a href="mailto:${cleanEmail}" style="color:#634aaa">${cleanEmail}</a>
                  </td>
                </tr>
                <tr style="border-top:1px solid #f0ebff">
                  <td style="padding:10px 0;color:#6e6494;font-size:13px">Date</td>
                  <td style="padding:10px 0;font-size:14px">${new Date().toLocaleString('en-US', { dateStyle: 'long', timeStyle: 'short' })}</td>
                </tr>
                <tr style="border-top:1px solid #f0ebff">
                  <td style="padding:10px 0;color:#6e6494;font-size:13px">Total subscribers</td>
                  <td style="padding:10px 0;font-size:14px">${rows.length}</td>
                </tr>
              </table>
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
    pdfUrl:  process.env.PDF_URL || null,
  });
});

// ── API: Admin — list subscribers ─────────────────────────────────────────────
app.get('/api/subscribers', (req, res) => {
  const token = req.query.token;
  if (!process.env.ADMIN_TOKEN || token !== process.env.ADMIN_TOKEN) {
    return res.status(401).json({ error: 'Unauthorized' });
  }
  res.json(readDB());
});

// ── API: Admin — export CSV ───────────────────────────────────────────────────
app.get('/api/subscribers/export', (req, res) => {
  const token = req.query.token;
  if (!process.env.ADMIN_TOKEN || token !== process.env.ADMIN_TOKEN) {
    return res.status(401).json({ error: 'Unauthorized' });
  }
  const rows = readDB();
  const csv = [
    'id,name,email,source,created_at',
    ...rows.map(r => `${r.id},"${r.name}","${r.email}","${r.source}","${r.created_at}"`),
  ].join('\n');
  res.setHeader('Content-Type', 'text/csv');
  res.setHeader('Content-Disposition', 'attachment; filename="subscribers.csv"');
  res.send(csv);
});

// Fallback — serve index.html
app.get('*', (_req, res) => {
  res.sendFile(path.join(__dirname, 'public', 'index.html'));
});

app.listen(PORT, () => {
  console.log(`Server running → http://localhost:${PORT}`);
});
