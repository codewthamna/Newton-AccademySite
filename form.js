document.getElementById("studentform").addEventListener("submit", function(e){
    e.preventDefault();
    let studentName=document.getElementById("name").value;
  let studentEmail=document.getElementById("email").value;
 let fatherName=document.getElementById("fathername").value;
let studentPassword=document.getElementById("password").value;
let studentDob1 =document.getElementById("dob1").value;
let studentDob2 =document.getElementById("dob2").value;
let studentDob3 =document.getElementById("dob3").value;
let studentMob =document.getElementById("mobile").value;
let studentCity =document.getElementById("city").value;






 if (
        !studentName || !studentEmail || !fatherName ||
        !studentPassword || !studentDob1 || !studentDob2 ||
        !studentDob3 || !studentMob || !studentCity
    ) {
        e.preventDefault(); // stop form submit
        document.getElementById("registerMsg").innerText =
            "⚠ Please fill all fields!";
        return;
    }

    document.getElementById("registerMsg").innerText =
        "✅ Form submitted successfully!";
});