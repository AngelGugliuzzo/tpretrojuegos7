create database retro3;

USE retro3;

CREATE TABLE categorias(
   id INT UNSIGNED NOT NULL AUTO_INCREMENT,
   nombre VARCHAR(100),
   PRIMARY KEY(id));


INSERT INTO categorias (id, nombre) VALUES 
   (1,'accion'),
   (2,'pelea'),
   (3,'aventura');

CREATE TABLE consolas(
    id int(11) NOT NULL AUTO_INCREMENT,
    marca VARCHAR(100),
    imagen VARCHAR(100),
    descripcion TEXT,
    PRIMARY KEY(id));
   

   INSERT INTO consolas(id,marca,imagen,descripcion) VALUES

  (1,'Arcade','img/consolas/arcade.png','Son las máquinas de videojuegos que funcionan con monedas y que se encuentran comúnmente en lugares públicos como bares, restaurantes y salones de juegos.') ,
  (2,'Nintendo','img/consolas/nintendo64.png','Empresa japonesa multinacional de entretenimiento, reconocida mundialmente por la creación y distribución de videojuegos y consolas. Inicialmente fundada en 1889 como fabricante de cartas, ha evolucionado hasta convertirse en un líder global en la industria del entretenimiento interactivo.'),
  (3,'Sega','img/consolas/sega.png','empresa japonesa de videojuegos, conocida por desarrollar y publicar juegos para consolas, arcade y dispositivos móviles. También es conocida por sus consolas de videojuegos como la Sega Genesis (Mega Drive) y la Dreamcast.');



CREATE TABLE IF NOT EXISTS productos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  portada VARCHAR(150) NOT NULL,
  categoria_id INT UNSIGNED NOT NULL,       
  consola VARCHAR(300) NOT NULL,
  titulo VARCHAR(300) NOT NULL,
  publicacion VARCHAR(300) NOT NULL,
  puntuacion INT NOT NULL,
  bajada TEXT NOT NULL,
  PRIMARY KEY (id),
  INDEX idx_categoria_id (categoria_id),
  CONSTRAINT fk_productos_categorias
    FOREIGN KEY (categoria_id)
    REFERENCES categorias(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE); 
            

INSERT INTO productos (id, portada,categoria_id, consola, titulo, publicacion, puntuacion, bajada) VALUES

(1, 'img/accion/contra.jpg',1,'Arcade','Contra', 'Febrero, 1987',8,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(2, 'img/accion/Metal.jpg',1,'Arcade','Metal', 'Febrero, 1987',8,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(3, 'img/accion/doom.jpg',1,'Nintendo','Doom', 'Marzo, 1993',10,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(4, 'img/accion/ninja.jpg',1,'Sega','Dinja', 'Febrero, 1986',10,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(5, 'img/accion/Castlevania.jpg',1,'Nintendo','Castlevania', 'Marzo, 1986',7,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(6, 'img/pelea/streetfighter21991.jpg',2,'sega','Street Fighter', 'Febrero, 1987',6,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(7, 'img/pelea/mortalkombat1992.png',2,'Arcade','Mortal Kombat', 'Marzo, 1992',9,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(8, 'img/pelea/double dragon.jpeg',2,'Sega','Double Dragon', 'Febrero, 1987',8,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(9, 'img/pelea/FinalFight1989.png',2,'Nintendo','Final Fight', 'Febrero, 1989',7,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(10, 'img/pelea/streetsofrage1991.png',2,'Arcade','Streets of Rage', 'Marzo, 1991',10,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(11, 'img/aventura/don.jpg',3,'Arcade','Don King Kong', 'Febrero, 1983',8,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(12, 'img/aventura/gost.png',3,'Sega','Gost Goblings', 'Mazo, 1986',6,'Jugás como un caballero (Sir Arthur) que pelea contra demonios y fantasmas para rescatar a una princesa. ¡Muy difícil puna aspiradora para atrapar fantasmas. Divertido y con mucha atmósfera espeluznante.'),  

(13, 'img/aventura/hauntedHouse.jpg',3,'Nintendo','Haunted House', 'Febrero, 1987',8,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(14, 'img/aventura/pacman.jpg',3,'Arcade','Pacman', 'Diciembre, 1980',10,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!'),  

(15, 'img/aventura/luigi.jpg',3,'Sega','Luigi', 'Febrero, 1987',7,'Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!') ; 




CREATE TABLE usuarios(
    id int UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(100),
    nombre_usuario VARCHAR(100),
    nombre_completo VARCHAR(100),
    pass VARCHAR(100),
    PRIMARY KEY(id));

   INSERT INTO usuarios(id,email,nombre_usuario,nombre_completo,pass) VALUES 
    (1,'carogarive@gmail.com','avatar4','Lara Agustina Devoto','mujermaravilla'),
    (2,'angelgugliuzzo@gmail.com','ironman','Angel Gugliuzzo','ironman'),
    (3,'laraagustinadevoto22@gmail.com','nombreusuario','Carolina Rios','password'),
    (4,'quipildorprogramacion@gmail.com','quipildorprogramacion','Paula Estefania Quipildor','daria');

