// app.js

// Importar las funciones necesarias desde los SDKs de Firebase
import { initializeApp } from "https://www.gstatic.com/firebasejs/9.22.2/firebase-app.js";
import { 
  getAuth, 
  createUserWithEmailAndPassword, 
  signInWithEmailAndPassword, 
  signOut, 
  onAuthStateChanged 
} from "https://www.gstatic.com/firebasejs/9.22.2/firebase-auth.js";
import { 
  getFirestore, 
  collection, 
  addDoc, 
  query, 
  where, 
  onSnapshot, 
  deleteDoc, 
  doc, 
  orderBy,
  getDoc,
  updateDoc
} from "https://www.gstatic.com/firebasejs/9.22.2/firebase-firestore.js";

// Tu configuración de Firebase (reemplaza con la tuya)
const firebaseConfig = {
  apiKey: "AIzaSyCB8hXAy7QeOZVJ83Th8l4tBNgor4Emt6o",
  authDomain: "notaswebapp-ef69b.firebaseapp.com",
  projectId: "notaswebapp-ef69b",
  storageBucket: "notaswebapp-ef69b.appspot.com",
  messagingSenderId: "192342302583",
  appId: "1:192342302583:web:e39729ccd7138bf9c8cb72"
};

// Inicializar Firebase
const app = initializeApp(firebaseConfig);
const auth = getAuth(app);
const db = getFirestore(app);

// Seleccionar elementos del DOM
const registerForm = document.getElementById('form-register');
const loginForm = document.getElementById('form-login');
const logoutButton = document.getElementById('logout').querySelector('button');
const notesForm = document.getElementById('form-add-note');
const notesContainer = document.getElementById('notes-container');
const editForm = document.getElementById('form-edit-note');

// Variable para almacenar la función de desuscripción del escuchador de Firestore
let unsubscribeNotes = null;

// Registro de Usuarios
registerForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const email = document.getElementById('register-email').value.trim();
  const password = document.getElementById('register-password').value.trim();

  if (email === '' || password === '') {
    alert('Por favor, completa todos los campos de registro.');
    return;
  }

  try {
    const userCredential = await createUserWithEmailAndPassword(auth, email, password);
    console.log('Usuario registrado:', userCredential.user);
    registerForm.reset();
  } catch (error) {
    console.error('Error en el registro:', error);
    alert(`Error en el registro: ${error.message}`);
  }
});

// Inicio de Sesión
loginForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value.trim();

  if (email === '' || password === '') {
    alert('Por favor, completa todos los campos de inicio de sesión.');
    return;
  }

  try {
    const userCredential = await signInWithEmailAndPassword(auth, email, password);
    console.log('Usuario inició sesión:', userCredential.user);
    loginForm.reset();
  } catch (error) {
    console.error('Error en inicio de sesión:', error);
    alert(`Error en inicio de sesión: ${error.message}`);
  }
});

// Cerrar Sesión
logoutButton.addEventListener('click', async () => {
  try {
    await signOut(auth);
    console.log('Usuario cerró sesión');
  } catch (error) {
    console.error('Error al cerrar sesión:', error);
    alert(`Error al cerrar sesión: ${error.message}`);
  }
});

// Escuchar cambios en la autenticación
onAuthStateChanged(auth, (user) => {
  if (user) {
    console.log('Usuario activo:', user);
    document.getElementById('register-form').style.display = 'none';
    document.getElementById('login-form').style.display = 'none';
    document.getElementById('logout').style.display = 'block';
    document.getElementById('notes-form').style.display = 'block';
    document.getElementById('notes-list').style.display = 'block';
    showNotes(user.uid);
  } else {
    console.log('No hay usuario activo');
    document.getElementById('register-form').style.display = 'block';
    document.getElementById('login-form').style.display = 'block';
    document.getElementById('logout').style.display = 'none';
    document.getElementById('notes-form').style.display = 'none';
    document.getElementById('notes-list').style.display = 'none';
    notesContainer.innerHTML = '';

    // Si hay un escuchador activo, desuscribirse
    if (unsubscribeNotes) {
      unsubscribeNotes();
      unsubscribeNotes = null;
    }
  }
});

// Agregar Nota
notesForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const title = document.getElementById('note-title').value.trim();
  const content = document.getElementById('note-content').value.trim();
  const user = auth.currentUser;

  if (title === '' || content === '') {
    alert('Por favor, completa todos los campos de la nota.');
    return;
  }

  if (user) {
    try {
      await addDoc(collection(db, 'notes'), {
        userId: user.uid, // Asegúrate de que este campo coincide con las reglas de seguridad
        title: title,
        content: content,
        timestamp: new Date()
      });
      console.log('Nota agregada');
      notesForm.reset();
    } catch (error) {
      console.error('Error al agregar nota:', error);
      alert(`Error al agregar nota: ${error.message}`);
    }
  } else {
    alert('No hay usuario autenticado.');
  }
});

// Mostrar Notas en Tiempo Real
const showNotes = (userId) => {
  // Crear una consulta para obtener las notas del usuario autenticado, ordenadas por timestamp descendente
  const q = query(
    collection(db, 'notes'),
    where('userId', '==', userId),
    orderBy('timestamp', 'desc')
  );

  // Configurar el escuchador de Firestore
  unsubscribeNotes = onSnapshot(q, (querySnapshot) => {
    notesContainer.innerHTML = '';
    querySnapshot.forEach((doc) => {
      const note = doc.data();
      const noteDiv = document.createElement('div');
      noteDiv.classList.add('card', 'mb-3');
      noteDiv.innerHTML = `
        <div class="card-body">
          <h5 class="card-title">${note.title}</h5>
          <p class="card-text">${note.content}</p>
          <button class="btn btn-primary btn-edit" data-id="${doc.id}">Editar</button>
          <button class="btn btn-danger btn-delete" data-id="${doc.id}">Eliminar</button>
        </div>
      `;
      notesContainer.appendChild(noteDiv);
    });

    // Agregar event listeners a los botones de eliminar y editar
    document.querySelectorAll('.btn-delete').forEach(button => {
      button.addEventListener('click', async (e) => {
        const id = e.target.getAttribute('data-id');
        try {
          await deleteDoc(doc(db, 'notes', id));
          console.log('Nota eliminada');
        } catch (error) {
          console.error('Error al eliminar nota:', error);
          alert(`Error al eliminar nota: ${error.message}`);
        }
      });
    });

    document.querySelectorAll('.btn-edit').forEach(button => {
      button.addEventListener('click', async (e) => {
        const id = e.target.getAttribute('data-id');
        try {
          const noteDoc = await getDoc(doc(db, 'notes', id));
          if (noteDoc.exists()) {
            const noteData = noteDoc.data();
            // Rellenar los campos del modal con los datos actuales
            document.getElementById('edit-note-id').value = id;
            document.getElementById('edit-note-title').value = noteData.title;
            document.getElementById('edit-note-content').value = noteData.content;
            // Mostrar el modal
            $('#editNoteModal').modal('show');
          } else {
            console.log('No existe la nota con ID:', id);
          }
        } catch (error) {
          console.error('Error al obtener la nota:', error);
          alert(`Error al obtener la nota: ${error.message}`);
        }
      });
    });
  }, (error) => {
    console.error('Error al obtener notas:', error);
    alert(`Error al obtener notas: ${error.message}`);
  });
};

// Editar Nota
editForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('edit-note-id').value;
  const title = document.getElementById('edit-note-title').value.trim();
  const content = document.getElementById('edit-note-content').value.trim();

  if (title === '' || content === '') {
    alert('Por favor, completa todos los campos de la nota.');
    return;
  }

  try {
    await updateDoc(doc(db, 'notes', id), {
      title: title,
      content: content,
      timestamp: new Date() // Actualizar el timestamp si lo deseas
    });
    console.log('Nota actualizada');
    editForm.reset();
    $('#editNoteModal').modal('hide');
  } catch (error) {
    console.error('Error al actualizar la nota:', error);
    alert(`Error al actualizar la nota: ${error.message}`);
  }
});
