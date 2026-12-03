const express = require('express');

const app = express();
const PORT = 3000;

if (process.env.NODE_ENV !== 'production') {
  const morgan = require('morgan');
  app.use(morgan('dev'));
}

app.get('/', (req, res) => {
  res.type('text/plain').send('Main Route /');
});

app.get('/api/customers/', (req, res) => {
  res.type('text/plain').send('/api/customers/ Route');
});

require('./src/routes/findOneCustomerFromJSONfile.js')(app);

app.listen(PORT, () => {
  console.log(`Customer API listening on http://localhost:${PORT}`);
});
