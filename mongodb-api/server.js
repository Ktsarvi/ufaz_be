import cors from "cors";
import dotenv from "dotenv";
import express from "express";
import { connectDB } from "./config/db.js";
import customerRoutes from "./routes/customerRoutes.js";

dotenv.config({ quiet: true });

const app = express();
const PORT = process.env.PORT || 3000;

app.use(cors());

app.get("/", (req, res) => {
  res.json({ message: "API is running" });
});

app.use("/api/customers", customerRoutes);

app.use((error, req, res, next) => {
  if (res.headersSent) {
    return next(error);
  }

  console.error(`Request failed (${error.name}).`);
  return res.status(500).json({ message: "Failed to read customer data" });
});

try {
  await connectDB();

  app.listen(PORT, (error) => {
    if (error) {
      console.error(error.message);
      process.exit(1);
    }

    console.log(`MongoDB customer API running at http://localhost:${PORT}`);
  });
} catch (error) {
  console.error(error.message);
  process.exitCode = 1;
}
