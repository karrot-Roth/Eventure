
        document.addEventListener('DOMContentLoaded', function() {
            // Initially hide the register-info-box and show the login-show panel
            document.querySelector('.register-info-box').style.display = 'none';
            document.querySelector('.login-show').classList.add('show-log-panel');
        });

        document.querySelectorAll('.login-reg-panel input[type="radio"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                var logLoginShow = document.getElementById('log-login-show');
                var logRegShow = document.getElementById('log-reg-show');
                
                if (logLoginShow.checked) {
                    document.querySelector('.register-info-box').style.display = 'none'; 
                    document.querySelector('.login-info-box').style.display = 'block';
                    
                    document.querySelector('.white-panel').classList.add('right-log');
                    document.querySelector('.register-show').classList.add('show-log-panel');
                    document.querySelector('.login-show').classList.remove('show-log-panel');
                    
                } else if (logRegShow.checked) {
                    document.querySelector('.register-info-box').style.display = 'block';
                    document.querySelector('.login-info-box').style.display = 'none';
                    
                    document.querySelector('.white-panel').classList.remove('right-log');
                    
                    document.querySelector('.login-show').classList.add('show-log-panel');
                    document.querySelector('.register-show').classList.remove('show-log-panel');
                }
            });
        });
    