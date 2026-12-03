const customers = require('../db/data-customers.js');

module.exports = (app) => {
  app.get('/api/customers/:id', (req, res) => {
    const rawId = req.params.id;
    const id = parseInt(rawId, 10);

    if (!/^\d+$/.test(rawId) || !Number.isSafeInteger(id) || id < 1) {
      return res.status(400).json({ error: 'Customer ID must be a positive integer.' });
    }

    const customer = customers.find((entry) => entry.customer_id === id);

    if (!customer) {
      return res.status(404).type('text/plain').send(`Customer_id ${id} not found`);
    }

    return res.json(customer);
  });
};
