#!/bin/bash
# Script para corrigir deployment no servidor

echo 'Corrigindo deployment...'

# Criar diretórios se não existirem
mkdir -p includes assets/css assets/js config classes middleware helpers templates admin student

# Definir permissões corretas
chmod 755 includes assets/css assets/js config classes middleware helpers templates admin student
chmod 644 includes/*.php assets/css/*.css assets/js/*.js config/*.php classes/*.php middleware/*.php helpers/*.php templates/*.php

echo 'Deployment corrigido!'
