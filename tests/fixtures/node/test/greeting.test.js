import assert from "node:assert/strict";
import { test } from "node:test";
import { greet } from "../src/greeting.js";

test("greet salue la personne nommée", () => {
  assert.equal(greet("Ada"), "Bonjour Ada");
});
