const express = require('express');

const app = express();
const PORT = process.env.PORT || 3000;
const HOST = process.env.HOST || process.env.IP || '0.0.0.0';

app.get(['/', '/node1'], (req, res) => {
  res.send('Bonjour Alwaysdata !');
});

app.listen(PORT, HOST, () => {
  console.log(`Serveur démarré sur ${HOST}:${PORT}`);
});
