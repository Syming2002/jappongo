const API_URL = "/api";

export async function testBackend() {
  const response = await fetch(`${API_URL}/test`);

  if (!response.ok) {
    throw new Error("Backend connection failed");
  }

  return response.json();
}
