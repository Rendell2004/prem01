
// Import the functions you need from the SDKs you need
  import { initializeApp } from "https://www.gstatic.com/firebasejs/12.4.0/firebase-app.js";
  import { getAnalytics } from "https://www.gstatic.com/firebasejs/12.4.0/firebase-analytics.js";
  // TODO: Add SDKs for Firebase products that you want to use
  // https://firebase.google.com/docs/web/setup#available-libraries

  // Your web app's Firebase configuration
  // For Firebase JS SDK v7.20.0 and later, measurementId is optional
  const firebaseConfig = {
    apiKey: "AIzaSyDyL3cVmzAgmOhCrKxpXMaqca1Le2MSPso",
    authDomain: "prem01-d5801.firebaseapp.com",
    databaseURL: "https://prem01-d5801-default-rtdb.firebaseio.com",
    projectId: "prem01-d5801",
    storageBucket: "prem01-d5801.firebasestorage.app",
    messagingSenderId: "15627675511",
    appId: "1:15627675511:web:5cf82656f22042cfe9e372",
    measurementId: "G-H396CBBBTP"
  };

  // Initialize Firebase
  const app = initializeApp(firebaseConfig);
  const analytics = getDatabase(app);

        document.getElementById('submitform').addEventListener('submit' , submitform);
        function submitform(e){
            e.preventDefault();

            var name=getInputval('name');
             var email=getInputval('email');
              var message=getInputval('message');

              saveMessage(name,email,message);

              document.getElementById('submitform').reset();
              alert("Message Sent Successfully!");
    
        }
        
        function getInputval(id){
            return document.getElementById(id).value;
        }

    function saveMessage(name , email , message){
        const messageref = ref(database, 'message');
        const newMessageref = push (messageref);
        set(newMessageref, {name , email , message });
    }
    