create table iu01wm (
sid int(9) not null auto_increment,
id int(9) not null,
div varchar(20),
name varchar(20),
dept varchar(20),
passwd varchar(20),
email varchar(35),
homepage varchar(35),
attend int(3),
report int(3),
midexam float(5,2),
finalexam float(5,2),
total float(5,2),
final_eval char(3),
primary key (sid)
);
