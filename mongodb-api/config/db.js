import mongoose from "mongoose";

export async function connectDB() {
  const uri = process.env.MONGODB_URI;
  if (!uri) {
    throw new Error("Set MONGODB_URI in mongodb-api/.env.");
  }

  if (/<[^>]+>/.test(uri)) {
    throw new Error(
      "Replace the placeholders in MONGODB_URI in mongodb-api/.env.",
    );
  }

  try {
    await mongoose.connect(uri, {
      dbName: "ecommerce",
      autoCreate: false,
      autoIndex: false,
      serverSelectionTimeoutMS: 10000,
    });
  } catch (error) {
    throw new Error(
      `MongoDB connection failed (${error.name}). Check the URI, database user, and Atlas IP access list.`,
    );
  }
}
