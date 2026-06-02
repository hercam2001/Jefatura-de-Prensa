// js/dataHandler.js
import { getFirestore, collection, getDocs } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-firestore.js";

// Conectamos a Firestore
const db = getFirestore();

// Función para cargar las tarjetas
export async function cargarTarjetas() {
  const tarjetasCol = collection(db, "tarjetas");
  const tarjetasSnapshot = await getDocs(tarjetasCol);
  const tarjetas = tarjetasSnapshot.docs.map(doc => doc.data());
  return tarjetas;
}
