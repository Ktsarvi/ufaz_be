import mongoose from "mongoose";

const customerSchema = new mongoose.Schema(
  {
    customer_id: { type: Number, required: true, min: 1 },
    first_name: { type: String, required: true, trim: true },
    last_name: { type: String, required: true, trim: true },
    email: { type: String, required: true, trim: true, lowercase: true },
    gender: { type: String, trim: true },
  },
  {
    collection: "customers",
    timestamps: false,
  },
);

export default mongoose.model("Customer", customerSchema);
