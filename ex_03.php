<?php

function mascararCPF($CPF){
return str_repeat('*', strlen($CPF) - 4) . substr($CPF, -4);
}

$cpf = "4334536453498";
echo mascararCPF($cpf);

?>