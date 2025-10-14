create database if not exists my_db;

use my_db;

drop table if exists users;
drop table if exists invoices;
drop table if exists transactions;

create table users (
	id int unsigned primary key auto_increment,
    email varchar(255) not null,
    full_name varchar(255) not null,
    is_active boolean default 0 not null,
    create_at datetime not null,
    key `is_active`(`is_active`),
    unique key `email`(`email`)
); 

-- describe users; 

insert into users (email, full_name, is_active, create_at)
	values
		('john@d.com', 'john d', 1, now()),
        ('jane@d.com', 'jane d', 1, now())
	;

select * from users; 
 
create table invoices (
	id int unsigned primary key auto_increment,
    amount decimal(10,2),
    user_id int unsigned,
    foreign key (user_id) references users(id) 
		on delete set null 
		on update cascade
);

insert into invoices (amount, user_id) 
	values
		(25, 1),
		(115.69, 2),
        (48.33, 1),
		(10500,1)
;

select * from invoices;

-- select invoices.id, amount, full_name
-- from invoices
-- inner join users on users.id= user_id
-- where amount < 100;

create table transactions (
	id int unsigned primary key auto_increment,
    date datetime not null,
    check_num int unsigned null,
    detail varchar(255) not null,
    amount decimal(10,2),
    user_id int unsigned,
    invoice_id int unsigned,
    foreign key (user_id) references users(id) 
		on delete set null 
		on update cascade
-- 	foreign key (invoice_id) references invoices(id) 
-- 		on delete set null 
-- 		on update cascade
);

insert into transactions (date, check_num, detail, amount, user_id)
	values
		(now(), 69, 'transaction test 1', 420.69, 1),
        (now(), 420, 'transaction test 2', 69.42, 2)
	;
    
select * from transactions;