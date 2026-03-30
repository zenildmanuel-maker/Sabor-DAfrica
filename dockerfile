# Usa uma imagem oficial do PHP
FROM php:8.1-cli

# Define o diretório de trabalho dentro do container
WORKDIR /app

# Copia todos os arquivos do projeto para dentro do container
COPY . /app

# Expõe a porta que o Render vai usar
EXPOSE 10000

# Comando para iniciar o servidor embutido do PHP
CMD ["php", "-S", "0.0.0.0:10000", "index.php"]
