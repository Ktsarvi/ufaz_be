import { Router } from "express";
import mongoose from "mongoose";
import Customer from "../models/Customer.js";

const router = Router();

router.get("/", async (req, res) => {
  const { customer_id: rawId } = req.query;

  if (rawId === undefined) {
    const customers = await Customer.find().sort({ customer_id: 1 }).lean();
    return res.json(customers);
  }

  if (typeof rawId !== "string" || !/^\d+$/.test(rawId)) {
    return res
      .status(400)
      .json({ message: "customer_id must be a positive whole number" });
  }

  const customerId = parseInt(rawId, 10);
  if (!Number.isSafeInteger(customerId) || customerId < 1) {
    return res
      .status(400)
      .json({ message: "customer_id must be a positive whole number" });
  }

  const customer = await Customer.findOne({ customer_id: customerId }).lean();
  if (!customer) {
    return res.status(404).json({ message: "Customer not found" });
  }

  return res.json(customer);
});

router.get("/:id", async (req, res) => {
  const { id } = req.params;
  if (!mongoose.isObjectIdOrHexString(id)) {
    return res.status(400).json({ message: "Invalid MongoDB ObjectId" });
  }

  const customer = await Customer.findById(id).lean();
  if (!customer) {
    return res.status(404).json({ message: "Customer not found" });
  }

  return res.json(customer);
});

export default router;
