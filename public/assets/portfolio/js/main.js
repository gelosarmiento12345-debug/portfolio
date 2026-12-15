document.addEventListener('DOMContentLoaded',()=>{
 const form=document.getElementById('contactForm'); if(!form)return;
 form.addEventListener('submit',async event=>{event.preventDefault();const feedback=document.getElementById('formFeedback');form.querySelectorAll('.form-control').forEach(el=>el.classList.remove('is-invalid'));let valid=true;
 for(const field of form.querySelectorAll('[required]')){if(!field.value.trim()||(field.type==='email'&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value.trim()))){field.classList.add('is-invalid');valid=false;}}
 if(!valid){feedback.innerHTML='<div class="alert alert-danger">Please complete all fields and enter a valid email.</div>';return;}
 try{const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'X-Requested-With':'XMLHttpRequest'}});const result=await response.json();feedback.innerHTML=`<div class="alert ${result.success?'alert-success':'alert-danger'}">${result.message}</div>`;if(result.errors)Object.keys(result.errors).forEach(key=>{const field=form.elements[key];if(field)field.classList.add('is-invalid');});if(result.success)form.reset();}
 catch(error){feedback.innerHTML='<div class="alert alert-danger">Unable to validate right now. Please try again.</div>';}
 });
});
