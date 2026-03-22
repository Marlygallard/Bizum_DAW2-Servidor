Email:
https://script.google.com/macros/s/AKfycbyTQg1kcuv56iRF5_KwLQ5Pjug0RlZ8gLY8Y24cfeBUpR2rHjXPXz0HM223V7xKln7p/exec

Register:
http://localhost:40080/ws.mybizum.com/ws.php?action=register&username=Marly&name=Lorena&lastname=gallardo&password=m123456789@&email=marly@gmail.com&gender=famele&def_lang=ESP

login:
pwd
a205bf0bc361df5266823dda28919ea9
DB
a205bf0bc361df5266823dda28919ea9

Login:
http://localhost:40080/ws.mybizum.com/ws.php?action=login&username=Marly&password=m123456789@&

logout:
http://localhost:40080/ws.mybizum.com/ws.php?action=logout&ssid=5A3B155A-1F76-4B39-93D1-D86B1B5D3660

recoverypassEmail
code = 46983
http://localhost:40080/ws.mybizum.com/ws.php?action=recoverypassEmail&email=karlvelty@gmail.com

recoverypassPIN
http://localhost:40080/ws.mybizum.com/ws.php?action=recoverypassPIN&email=karlvelty@gmail.com&pin=46983&password=123456qwerty@

changepass
Primero login
http://localhost:40080/ws.mybizum.com/ws.php?action=login&username=krlosgar&password=1q2w3e4r5t@
ssid anotarlo
F50E8281-E2DE-45C5-8A2E-AAA42E846F9D
http://localhost:40080/ws.mybizum.com/ws.php?action=changepass&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A&password=Antonio777@90&newpassword=MariaDB21@03

viewcon
http://localhost:40080/ws.mybizum.com/ws.php?action=viewcon

viewconhist
http://localhost:40080/ws.mybizum.com/ws.php?action=viewconhist

accvalidate:
Primero crear una cuenta
http://localhost:40080/ws.mybizum.com/ws.php?action=register&username=Maria&name=Maria&lastname=gallardo&password=m123456789@&email=marlygallardor@gmail.com&gender=F&def_lang=ESP

http://localhost:40080/ws.mybizum.com/ws.php?action=accvalidate&username=Maria&code=18909

listuser:
No tiene permisos de administrador, se cambia rol a true en la tabla users.
http://localhost:40080/ws.mybizum.com/ws.php?action=listusers&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A

checkpwd:
Sin parametro en URL
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd

Contraseña vacia
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd&pwd=

Contrseña Muy debil:
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd&pwd=123

Contraseña debil:
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd&pwd=123456789

Contraseña aceptable:
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd&pwd=123456789@

Contraseña fuerte:
http://localhost:40080/ws.mybizum.com/ws.php?action=checkpwd&pwd=123456789@aA1

checkuser -> verifica si el usuario existe para enviar dinero
Ususario -> El mismo destinatario va a recibir
http://localhost:40080/ws.mybizum.com/ws.php?action=checkuser&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A&username=krlosgar

Usuario -> Otro usuario va a recibir
http://localhost:40080/ws.mybizum.com/ws.php?action=checkuser&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A&username=Marly

Usuario-> Usuario no regitrado va a recibir
http://localhost:40080/ws.mybizum.com/ws.php?action=checkuser&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A&username=Mar

checkbalance -> Ususario debe estar logueado
http://localhost:40080/ws.mybizum.com/ws.php?action=checkbalance&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A

checklasttransaction
http://localhost:40080/ws.mybizum.com/ws.php?action=checklasttransaction&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A

getTransactions
http://localhost:40080/ws.mybizum.com/ws.php?action=getTransactions&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A

addTransaction
http://localhost:40080/ws.mybizum.com/ws.php?action=addTransaction&ssid=22ED2919-07D3-409B-B854-54ABB4ED8E5A&receiver=Marly&amount=50
