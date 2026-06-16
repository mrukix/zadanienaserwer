# Wybieramy lekką wersję Pythona  
FROM php:8.2-cli

# Ustawiamy folder roboczy wewnątrz kontenera  
WORKDIR /usr/src/myapp

# Kopiujemy resztę plików projektu  
COPY . /usr/src/myapp

# Komenda startowa  
CMD sh -c "php -S 0.0.0.0:${PORT:-5000}"
