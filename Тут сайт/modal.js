document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal');
    const openBtn = document.getElementById('openModal');
    const closeBtn = document.getElementById('closeModal');
    const formInputs = document.querySelectorAll('.modalTextWindow');
    
    // Собираем все инпуты в объект для удобства
    const inputs = {
        fullname: document.getElementById('fullname'),
        city: document.getElementById('city'),
        phone: document.getElementById('phone'),
        education: document.getElementById('education'),
        skills: document.getElementById('skills'),
        desired_skills: document.getElementById('desired_skills')
    };
    
    // Проверяем, что все элементы существуют
    for (const key in inputs) {
        if (!inputs[key]) {
            console.error(`Элемент с ID ${key} не найден!`);
            return;
        }
    }
    
    // Флаг, указывающий, что форма успешно отправлена
    let formSubmitted = false;

    // Открытие модалки
    openBtn.addEventListener('click', (e) => {
        e.preventDefault();
        modal.style.display = 'flex';
        formSubmitted = false; // Сбрасываем флаг при открытии
    });

    // Закрытие модалки при клике на фон - разрешено только если форма отправлена
    modal.addEventListener('click', (e) => {
        if (e.target === modal && formSubmitted) {
            modal.style.display = 'none';
        }
    });

    // Обработка кнопки "Готово"
    closeBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        
        let isValid = true;
        
        // Сбрасываем предыдущие ошибки
        formInputs.forEach(input => {
            input.classList.remove('error');
            const errorSpan = input.nextElementSibling;
            if (errorSpan && errorSpan.classList.contains('error-message')) {
                errorSpan.remove();
            }
        });
        
        // Проверяем каждое поле
        for (const key in inputs) {
            if (!inputs[key].value.trim()) {
                isValid = false;
                markInputAsInvalid(inputs[key]);
            }
        }
        
        if (!isValid) {
            // Анимация тряски для модалки
            modal.style.animation = 'shake 0.5s';
            setTimeout(() => {
                modal.style.animation = '';
            }, 500);
            return;
        }
        
        // Если все поля заполнены, отправляем данные
        const formData = {
            fullname: inputs.fullname.value,
            city: inputs.city.value,
            phone: inputs.phone.value,
            education: inputs.education.value,
            skills: inputs.skills.value,
            desired_skills: inputs.desired_skills.value
        };
        
        try {
            const response = await fetch('submit_form.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(formData)
            });

            if (response.ok) {
                formSubmitted = true; // Разрешаем закрытие
                modal.style.display = 'none';
                alert('Данные успешно отправлены!');
                
                // Очищаем поля
                Object.values(inputs).forEach(input => input.value = '');
            } else {
                alert('Ошибка при отправке данных');
            }
        } catch (error) {
            console.error('Ошибка:', error);
            alert('Сетевая ошибка');
        }
    });
    
    // Функция для пометки поля как невалидного
    function markInputAsInvalid(input) {
        input.classList.add('error');
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-message';
        errorSpan.textContent = 'Это поле обязательно';
        input.parentNode.insertBefore(errorSpan, input.nextSibling);
    }
});

// document.addEventListener('DOMContentLoaded', function() {
//     const modal = document.getElementById('modal');
//     const openBtn = document.getElementById('openModal');
//     const closeBtn = document.getElementById('closeModal');
    

//     const inputs = {
//         fullname: document.getElementById('fullname'),
//         city: document.getElementById('city'),
//         phone: document.getElementById('phone'),
//         education: document.getElementById('education'),
//         skills: document.getElementById('skills'),
//         desired_skills: document.getElementById('desired_skills')
//     };


//     for(const key in inputs) {
//         if(!inputs[key]) {
//             console.error(`Элемент с ID ${key} не найден!`);
//             return;
//         }
//     }

//     document.getElementById("openModal").addEventListener('click', () => {
//       if (modal.style.display === 'none' || !modal.style.display) {
//           modal.style.display = 'flex';
//       } else {
//           modal.style.display = 'none';
//       }
//   });
    
//     document.getElementById("closeModal").addEventListener('click', (e) => {
//       if (e.target === modal) {
//           modal.style.display = 'none';
//       }
//   });

//     // openBtn.addEventListener('click', () => {
//     //     if (modal.style.display === 'none' || !modal.style.display) {
//     //         modal.style.display = 'flex';
//     //     } else {
//     //         modal.style.display = 'none';
//     //     }
//     // });
  

//     closeBtn.addEventListener('click', async function(e) {
//         e.preventDefault();
        
//         const formData = {
//             fullname: inputs.fullname.value,
//             city: inputs.city.value,
//             phone: inputs.phone.value,
//             education: inputs.education.value,
//             skills: inputs.skills.value,
//             desired_skills: inputs.desired_skills.value
//         };

//         try {
//             const response = await fetch('submit_form.php', {
//                 method: 'POST',
//                 headers: { 'Content-Type': 'application/json' },
//                 body: JSON.stringify(formData)
//             });

//             if (response.ok) {
//                 modal.classList.add('hidden');
//                 alert('Данные успешно отправлены!');
//                 Object.values(inputs).forEach(input => input.value = '');
//             }
//         } catch (error) {
//             console.error('Ошибка:', error);
//             }
//         });
//     });
