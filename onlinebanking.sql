-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2024 at 03:29 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinebanking`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `accounts_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select acc_no ID, acc_name 'Account Name', c.name 'Customer Name', balance, acc_date Date, description Description, pin Pin from customers c , accounts a , users u where a.cus_no=c.cus_no and a.us_no=u.us_no and a.acc_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `accounts_pro` (IN `num` INT, IN `acc_name_sp` VARCHAR(40), IN `cus_no_sp` INT, IN `balance_sp` DOUBLE, IN `acc_date_sp` DATE, IN `description_sp` VARCHAR(40), IN `pin_sp` INT, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper="insert" then
if exists(select * from accounts where acc_name_sp=acc_name) then
select concat(acc_name_sp,' already exists') as msg;
if exists(select * from accounts where acc_name_sp=acc_name ) then
select concat('this account ',acc_name_sp,' already exists') as msg;
elseif balance_sp>0 then
select concat(balance_sp," haraagaaga kugu ma filno, fadlan lacag dhigo")as msg;
elseif balance_sp<0 then
select concat(balance_sp," haraagaaga kugu ma filno, fadlan lacag dhigo")as msg;
elseif acc_date_sp>current_date() then
select concat(acc_date_sp," waqtigaan lama gaarin") as msg;
elseif acc_date_sp<current_date() then
select concat(acc_date_sp," waqtigaan waa la soo dhaafay") as msg;
 end if;
else
insert into accounts values(null, acc_name_sp, cus_no_sp, balance_sp, acc_date_sp, description_sp, pin_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper="update" then
if exists(select * from accounts where acc_no=num) then
update accounts set acc_name=acc_name, cus_no=cus_no_sp, balance=balance, acc_date=acc_date, description=description_sp, pin=pin_sp, us_no=us_no_sp where acc_no=num;
select "update success" as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper="delete" then
if exists(select * from accounts where acc_no=num) then
if exists( select * from deposit where deposit.acc_no=num) then
select concat(num,' waxoo la xariiraa deposit Table, marka hore ka soo tirtir deposit table') as msg;
else if exists( select * from expense_payment where expense_payment.acc_no=num) then
select concat(num,' waxoo la xariiraa expense payment Table, marka hore ka soo tirtir expense payment table') as msg;
else if exists( select * from salary_payment where salary_payment.acc_no=num) then
select concat(num,' waxoo la xariiraa salary payment Table, marka hore ka soo tirtir salary payment table') as msg;
else if exists( select * from transfer_account where transfer_account.f_acc_no=num) then
select concat(num,' waxoo la xariiraa transfer account Table, marka hore ka soo tirtir transfer account table') as msg;
else if exists( select * from transfer_account where transfer_account.t_acc_no=num) then
select concat(num,' waxoo la xariiraa transfer account Table, marka hore ka soo tirtir transfer account table') as msg;
else if exists( select * from withdraw where withdraw.acc_no=num) then
select concat(num,' waxoo la xariiraa withdraw Table, marka hore ka soo tirtir withdraw table') as msg;
else
update accounts set deleted=1 where acc_no=num;
select "delete success" as msg;
end if; end if; end if; end if; end if; end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `accounts_view` ()   begin
select acc_no ID, acc_name 'Account Name', c.name 'Customer Name', balance, acc_date Date, description Description, pin Pin from customers c , accounts a , users u where a.cus_no=c.cus_no and a.us_no=u.us_no and a.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `address_pro` (IN `num` INT, IN `district_sp` VARCHAR(40), IN `village_sp` VARCHAR(40), IN `area_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper="insert" then
if exists(select * from address where district_sp=district and village_sp=village and area_sp=area) then
select concat(district_sp, village_sp, area_sp,' already exists') as msg;
else
insert into address values(null, district_sp, village_sp, area_sp,us_no_sp,0);
select "insert success" as msg;
end if;
when oper="update" then
if exists(select * from address where add_no=num) then
update address set district=district_sp, village=village_sp, area=area_sp, us_no=us_no_sp where add_no=num;
select "update success" as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper="delete" then
if exists(select * from address where add_no=num) then
if exists(select * from customers where customers.add_no=num) then
select concat(num,' waxoo la xariiraa customer table, marka hore ka soo tirtir customer table') as msg;
else if exists(select * from employee where employee.add_no=num) then
select concat(num,' waxoo la xariiraa employee table, marka hore ka soo tirtir employee table') as msg;
else
#delete from address where add_no=num;
update address set deleted=1 where add_no=num;
select "delete success" as msg;
end if; end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `address_view` ()   begin
select add_no ID, district District, village Village, area Area  from address a , users u where a.us_no=u.us_no and a.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `all_charge_salary` (IN `tariikh_sp` DATE, IN `account_id_sp` INT)  NO SQL begin

IF(tariikh_sp = '')THEN
SELECT 'Date can not empty' AS msg;
ELSE

if(read_salary() > read_balance(account_id_sp))THEN
SELECT 'insufficient balance' AS msg;
ELSE

#IF(tariikh_sp = monthName(charge_salary.cha_date))THEN
#SELECT 'already Exists' AS msg;
#ELSE
 if EXISTS(SELECT * FROM salary_charge c WHERE month(c.sal_date)=month(tariikh_sp) and year(c.sal_date)=year(tariikh_sp))THEN
 SELECT 'This Data ALready CHarged';
 ELSE
insert into salary_charge select null,a.asj_no num,a.salary,tariikh_sp,a.us_no,0 from  assjob a, employee e where e.emp_no=a.emp_no;
select concat('charged ',tariikh_sp,' success') as msg;

END IF;
END IF;
END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `assjob_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select asj_no ID, e.emp_name 'Employee Name', j.job_name 'Job Name', salary, ass_date Date from employee e , assjob a , job j where a.emp_no=e.emp_no and a.job_no=j.job_no and a.ass_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `assjob_pro` (IN `num` INT, IN `emp_no_sp` INT, IN `job_no_sp` INT, IN `salary_sp` DOUBLE, IN `ass_date_sp` DATE, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from assjob where emp_no_sp=emp_no and job_no_sp=job_no and salary_sp=salary and ass_date_sp=ass_date) then
select concat(emp_no_sp, job_no_sp, salary, ass_date_sp,' already exists') as msg;
elseif ass_date_sp>current_date() then
select concat(ass_date_sp," waqtigaan lama gaarin") as msg;
elseif ass_date_sp<current_date() then
select concat(ass_date_sp," waqtigaan waa la soo dhaafay") as msg;
else
insert into assjob values(null, emp_no_sp, job_no_sp, salary_sp, ass_date_sp,us_no_sp,0);
select 'insert success' as msg;
end if;
when oper='update' then
if exists(select * from assjob where asj_no=num) then
update assjob set emp_no=emp_no_sp, job_no=job_no_sp, salary=salary, ass_date=ass_date, us_no=us_no_sp where asj_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from assjob where asj_no=num) then
if exists(select * from salary_payment where salary_payment.asj_no=num) then
select concat(num,' waxoo la xariiraa salary payments, marka hore ka soo tirtir salary payments') as msg;
else if exists(select * from salary_charge where salary_charge.asj_no=num) then
select concat(num,' waxoo la xariiraa salary charge, marka haro ka soo tirtir salary charge') as msg;
else
update assjob a set deleted=1 where a.asj_no=num;
#delete from assjob where asj_no=num;
end if; end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `assjob_view` ()   begin
select asj_no ID, e.emp_name 'Employee Name', j.job_name 'Job Name', salary, ass_date Date from employee e , assjob a , job j , users u where a.emp_no=e.emp_no and a.job_no=j.job_no and a.us_no=u.us_no and a.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `auto_increment_pro` (IN `acc_name_value_sp` VARCHAR(40), IN `oper` VARCHAR(40), IN `num` INT)   begin
case
when oper='insert' then
if exists(select * from auto_increment where acc_name_value_sp=acc_name_value) then
select concat(acc_name_value_sp,' already exists') as msg;
else
insert into auto_increment values(null, acc_name_value_sp);
select 'insert success' as msg;
end if;
when oper='update' then
if exists(select * from auto_increment where id_no=num) then
update auto_increment set acc_name_value=acc_name_value_sp where id_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from auto_increment where id_no=num) then
delete from auto_increment where id_no=num;
select 'select success' as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `auto_increment_view` ()   begin
select id_no ID, acc_name_value 'Account Name' from auto_increment where id_no;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `compliance_certificates_pro` (IN `num` INT, IN `cus_no_sp` INT, IN `com_date_sp` DATE, IN `com_status_sp` VARCHAR(40), IN `description_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from compliance_certificates where cus_no_sp=cus_no and com_date_sp=com_date and com_status_sp=com_status and description_sp=description) then
select concat(cus_no_sp, com_date_sp, com_status_sp, description_sp,' already exists') as msg;
elseif com_date_sp>current_date() then
select concat(com_date_sp,' waqtigaa lama gaarin') as msg;
elseif com_date_sp<current_date() then
select concat(com_date_sp,' waqtigaa waala soo dhaafay') as msg;
else
insert into compliance_certificates values(null, cus_no_sp, com_date_sp, com_status_sp, description_sp, us_no_sp,0);
select 'insert success' as msg;
end if;
when oper='update' then
if exists(select * from compliance_certificates where com_no=num) then
update compliance_certificates set cus_no=cus_no_sp, com_date=com_date, com_status=com_status_sp, description=description_sp, us_no=us_no_sp where com_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from compliance_certificates where com_no=num) then
#delete from compliance_certificates where com_no=num;
update compliance_certificates set deleted=1 where com_no=num;
select 'delete success' as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `compliance_certificates_view` ()   begin
select com_no ID, c.name 'Customer Name', com_date Date, com_status 'Status', description Description  from customers c , compliance_certificates cc , users u where cc.cus_no=c.cus_no and cc.us_no=u.us_no and cc.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customers_bet` (IN `d1` DATE, IN `d2` DATE)   begin
CREATE TEMPORARY TABLE statements as select dep_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
deposit.dep_date Date ,deposit.description Description, deposit.amount Dr,  0 Cr  
from deposit, accounts, customers where customers.cus_no=accounts.cus_no and deposit.acc_no=accounts.acc_no;
INSERT INTO statements select with_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
withdraw.with_date Date, withdraw.description Description, withdraw.amount Dr, 0 Cr 
from accounts, withdraw, customers where accounts.cus_no=customers.cus_no and withdraw.acc_no=accounts.acc_no;
INSERT into statements select tr_no ID,a.acc_name 'Account Name', c.name 'Customer Name', 
tr_date Date, "send" Description, 0 Dr, amount Cr from transfer_account tr JOIN accounts a ON 
a.acc_no=tr.f_acc_no JOIN customers c ON c.cus_no=a.cus_no;
SELECT tr.tr_no ID,a.acc_name 'Account Number',c.name 'Customer Name',
tr_date Date,"Recived" Description, amount Dr,0 Cr from transfer_account tr JOIN accounts a 
ON a.acc_no=tr.t_acc_no JOIN customers c ON c.cus_no=a.cus_no;
#SELECT * FROM statements ORDER BY Date ASC

set @bal=0;
#set @no=0;
SELECT  @no:=@no+1 ID,'Account Number','Customer Name', Description, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where Date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customers_between` (IN `num` INT, IN `d1` DATE, IN `d2` DATE)   begin
CREATE TEMPORARY TABLE statements as 
select d.dep_no ID, a.acc_name Account_number, c.name Customer_name,d.description Description, d.dep_date Date, d.amount Dr, 0 Cr  from accounts a , deposit d ,  customers c where d.acc_no=a.acc_no and a.cus_no=c.cus_no and d.deleted=0;
insert into statements
select w.with_no ID, a.acc_name Account_number, c.name Customer_name,w.description Description, w.with_date Date,  0 Cr,w.amount Dr  from accounts a , withdraw w ,  customers c where w.acc_no=a.acc_no and a.cus_no=c.cus_no and w.deleted=0;
insert into statements
select f.tr_no ID, a.acc_name Account_number, c.name Customer_name,f.description Description, f.tr_date Date,f.amount Dr,  0 Cr  from accounts a , transfer_account f ,  customers c where f.f_acc_no=a.acc_no and a.cus_no=c.cus_no and f.deleted=0;
insert into statements
select t.tr_no ID, a.acc_name Account_number, c.name Customer_name,t.description Description, t.tr_date Date, 0 Cr ,t.amount Dr from accounts a , transfer_account t ,  customers c where t.t_acc_no=a.acc_no and a.cus_no=c.cus_no and t.deleted=0;
set @bal=0;
set @no=0;
SELECT  @no:=@no+1 ID,Account_number,Customer_name, Description, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where ID=num and Date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customers_pro` (IN `num` INT, IN `name_sp` VARCHAR(100), IN `tell_sp` VARCHAR(100), IN `sex_sp` VARCHAR(100), IN `birth_date` DATE, IN `place_birth` VARCHAR(100), IN `email_sp` VARCHAR(100), IN `inh_no_sp` INT, IN `res_no_sp` INT, IN `add_no_sp` INT, IN `image_sp` VARCHAR(100), IN `signature_sp` VARCHAR(100), IN `passaport_sp` VARCHAR(100), IN `type_sp` VARCHAR(100), IN `oper` VARCHAR(10))  NO SQL BEGIN
CASE

WHEN oper = 'delete' THEN
IF EXISTS(SELECT * FROM customers WHERE cus_no = num) THEN
                -- Check for dependencies in multiple tables
IF EXISTS (
SELECT 1 FROM accounts a WHERE a.cus_no = num
) THEN
SELECT CONCAT(num, ' is a member of accounts table. Please delete from this table first.') AS msg;
ELSE
                    -- Check if there are any dependencies in other tables
DELETE FROM customers WHERE cus_no = num;
SELECT 'Deleted successfully' AS msg;
#END IF;
END IF;
ELSE
SELECT CONCAT(num, ' is not a valid customers number') AS msg;
END IF;

WHEN oper = 'insert' THEN
IF (name_sp = '' OR tell_sp = '' OR sex_sp = '' OR birth_date = '' OR place_birth = '' OR email_sp = '' OR inh_no_sp = 0 OR res_no_sp = 0 OR add_no_sp= 0 OR image_sp = '' OR signature_sp = '' OR passaport_sp='' OR type_sp = '' )THEN
SELECT 'Fill in the blank spaces' AS msg;
ELSE
IF NOT EXISTS (
SELECT * FROM inhritance i, responsible r, address a WHERE i.inh_no = inh_no_sp AND r.res_no = res_no_sp AND a.add_no = add_no_sp ) THEN
SELECT 'Enter Correct Information' AS msg;
ELSE
IF EXISTS (SELECT * FROM customers c WHERE c.name = name_sp AND c.tell = tell_sp)THEN
SELECT CONCAT(tell_sp, ' This customer already exists') AS msg;
ELSE
INSERT INTO customers VALUES (NULL, name_sp, tell_sp, sex_sp, birth_date, place_birth, email_sp, inh_no_sp, res_no_sp, add_no_sp, image_sp,signature_sp,passaport_sp,type_sp);
SELECT 'Insert successful' AS msg;
END IF;
END IF;
END IF;



ELSE
SELECT 'Invalid operation. Please use oper = "delete", "insert", or "update".' AS msg;

END CASE;

END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customers_sin` (IN `num` INT, IN `d1` DATE, IN `d2` DATE)   begin
CREATE TEMPORARY TABLE statements as select dep_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
deposit.dep_date Date ,deposit.description Description, deposit.amount Dr,  0 Cr  
from deposit, accounts, customers where customers.cus_no=accounts.cus_no and deposit.acc_no=accounts.acc_no;

INSERT INTO statements select with_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
withdraw.with_date Date, withdraw.description Description, withdraw.amount Dr, 0 Cr 
from accounts, withdraw, customers where accounts.cus_no=customers.cus_no and withdraw.acc_no=accounts.acc_no;

INSERT into statements select tr_no ID,a.acc_name 'Account Name', c.name 'Customer Name', 
tr_date Date, "send" Description, 0 Dr, amount Cr from transfer_account tr JOIN accounts a ON 
a.acc_no=tr.f_acc_no JOIN customers c ON c.cus_no=a.cus_no;

SELECT tr.tr_no ID,a.acc_name 'Account Number',c.name 'Customer Name',
tr_date Date,"Recived" Description, amount Dr,0 Cr from transfer_account tr JOIN accounts a 
ON a.acc_no=tr.t_acc_no JOIN customers c ON c.cus_no=a.cus_no;
#SELECT * FROM statements ORDER BY Date ASC

set @bal=0;
set @no=0;
SELECT  @no:=@no+1 ID,'Account Number','Customer Name', Description, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where ID=num and Date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customers_single` (IN `num` INT)   begin
CREATE TEMPORARY TABLE statements as 
select d.dep_no ID, a.acc_name Account_number, c.name Customer_name,d.description Description, d.dep_date Date, d.amount Dr, 0 Cr  from accounts a , deposit d ,  customers c where d.acc_no=a.acc_no and a.cus_no=c.cus_no and d.deleted=0;
insert into statements
select w.with_no ID, a.acc_name Account_number, c.name Customer_name,w.description Description, w.with_date Date,  0 Cr,w.amount Dr  from accounts a , withdraw w ,  customers c where w.acc_no=a.acc_no and a.cus_no=c.cus_no and w.deleted=0;
insert into statements
select f.tr_no ID, a.acc_name Account_number, c.name Customer_name,f.description Description, f.tr_date Date,f.amount Dr,  0 Cr  from accounts a , transfer_account f ,  customers c where f.f_acc_no=a.acc_no and a.cus_no=c.cus_no and f.deleted=0;
insert into statements
select t.tr_no ID, a.acc_name Account_number, c.name Customer_name,t.description Description, t.tr_date Date, 0 Cr ,t.amount Dr from accounts a , transfer_account t ,  customers c where t.t_acc_no=a.acc_no and a.cus_no=c.cus_no and t.deleted=0;
set @bal=0;
set @no=0;
SELECT  @no:=@no+1 ID,Account_number,Customer_name, Description, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where ID=num;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customer_sin` (IN `num` INT)   begin
CREATE TEMPORARY TABLE statements as select dep_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
deposit.dep_date Date ,deposit.description Description, deposit.amount Dr,  0 Cr  
from deposit, accounts, customers where customers.cus_no=accounts.cus_no and deposit.acc_no=accounts.acc_no;

INSERT INTO statements select with_no ID, accounts.acc_name 'Account Name', customers.name 'Customer Name', 
withdraw.with_date Date, withdraw.description Description,0 Cr, withdraw.amount Dr
from accounts, withdraw, customers where accounts.cus_no=customers.cus_no and withdraw.acc_no=accounts.acc_no;

INSERT into statements select tr_no ID,a.acc_name 'Account Name', c.name 'Customer Name', 
tr_date Date, "send" Description, 0 Dr, amount Cr from transfer_account tr JOIN accounts a ON 
a.acc_no=tr.f_acc_no JOIN customers c ON c.cus_no=a.cus_no;

SELECT tr.tr_no ID,a.acc_name 'Account Number',c.name 'Customer Name',
tr_date Date,"Recived" Description, 0 Cr, amount Dr from transfer_account tr JOIN accounts a 
ON a.acc_no=tr.t_acc_no JOIN customers c ON c.cus_no=a.cus_no;
#SELECT * FROM statements ORDER BY Date ASC

set @bal=0;
set @no=0;
SELECT  @no:=@no+1 ID,'Account Number','Customer Name', Description, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where ID=num;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `customer_view` ()   begin
select cus_no ID, name Name, c.tell Tell, sex Sex, birth_date 'Birth Date', place_birth 'Place Birth', c.email Email, i.inh_name 'inhritance Name', r.res_name 'Responsible Name', concat(a.district,' - ',a.village,' - ',a.area) address, passpord_no passpord_No, type Type from inhritance i , responsible r , address a , customers c , users u where c.inh_no=i.inh_no and c.res_no=r.res_no and c.add_no=a.add_no and c.us_no=u.us_no and c.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `deposit_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select dep_no ID, a.acc_name 'Account Name', amount Amount, dep_date Date,d. description Description from accounts a , deposit d , users u where d.acc_no=a.acc_no and d.us_no=u.us_no and d.dep_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `deposit_pro` (IN `num` INT, IN `acc_no_sp` INT, IN `amount_sp` DOUBLE, IN `dep_date_sp` DATE, IN `description_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from deposit where acc_no_sp=acc_no) then
select concat(acc_no_sp, amount_sp, dep_date_sp, description_sp,' already exists') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar lama dhigi karo")as msg;
elseif dep_date_sp>current_date() then
select concat(dep_date_sp,' waqtigaan lama gaarin') as msg;
elseif dep_date_sp<current_date() then
select concat(dep_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into deposit values(null, acc_no_sp, amount_sp, dep_date_sp, description_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from deposit where dep_no=num) then
update deposit set acc_no=acc_no_sp, amount=amount, dep_date=dep_date, description=description_sp, us_no=us_no_sp where dep_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from deposit where dep_no=num) then
#delete from deposit where dep_no=num;
update deposit set deleted=1 where dep_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `deposit_view` ()   begin
select dep_no ID, a.acc_name 'Account Name', amount Amount, dep_date Date,d. description Description from accounts a , deposit d , users u where d.acc_no=a.acc_no and d.us_no=u.us_no and d.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_attendence_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select emp_att_no ID, e.emp_name 'Employee Name', att_date Date, time_in 'Time in', time_out 'Time Out' from employee e , employee_attendence ea , users u where ea.emp_no=e.emp_no and ea.us_no=u.us_no and ass_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_attendence_pro` (IN `num` INT, IN `emp_no_sp` INT, IN `att_date_sp` DATE, IN `time_in_sp` TIME, IN `time_out_sp` TIME, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from employee_attendence where emp_no_sp=emp_no and att_date_sp=att_date and time_in_sp=time_in and time_out_sp=time_out) then
select concat(emp_no_sp,att_date_sp, time_in_sp, time_out_sp,' already exists') as msg;
elseif att_date_sp>current_date() then
select concat(att_date_sp,' waqtigaan lama gaarin') as msg;
elseif att_date_sp<current_date() then
select concat(att_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into employee_attendence values(null, emp_no_sp, att_date_sp, time_in_sp, time_out_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from employee_attendence where emp_att_no=num) then
update employee_attendence set emp_no=emp_no_sp, att_date=att_date, time_in=time_in_sp, time_out=time_out_sp, us_no=us_no_sp where emp_att_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from employee_attendence where emp_att_no=num) then
#delete from employee_attendence where emp_att_no=num;
update employee_attendence set deleted=1 where emp_att_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_attendence_view` ()   begin
select emp_att_no ID, e.emp_name 'Employee Name', att_date Date, time_in 'Time in', time_out 'Time Out' from employee e , employee_attendence ea , users u where ea.emp_no=e.emp_no and ea.us_no=u.us_no and ea.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_pro` (IN `num` INT, IN `emp_name_sp` VARCHAR(40), IN `tell_sp` VARCHAR(40), IN `sex_sp` VARCHAR(40), IN `birth_date_sp` DATE, IN `place_birth_sp` VARCHAR(40), IN `email_sp` VARCHAR(40), IN `add_no_sp` INT, IN `res_no_sp` INT, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from employee where emp_name_sp=emp_name and tell_sp=tell) then
select cocnat(emp_name_sp, tell_sp,' already exists') as msg;
else
insert into employee values(null,emp_name_sp, tell_sp, sex_sp, birth_date_sp, place_birth_sp, email_sp, add_no_sp, res_no_sp, us_no_sp, 0);
select 'insert success' as msg;
end if;
when oper='update' then
if exists(select * from employee where emp_no=num) then
update employee set emp_name=emp_name_sp, tell=tell_sp, sex=sex_sp, birth_date=birth_date_sp, place_birth=place_birth_sp, email=email_sp, add_no=add_no_sp, res_no=res_no_sp, us_no=us_no_sp where emp_no=num;
select 'update success' as msg;
else
select concat(num,' is not found ') as msg;
end if;
when oper='delete' then 
if exists(select * from employee where emp_no=num) then
if exists(select * from assjob where assjob.emp_no=num) then
select concat(num,' waxoo la xariiraa Assign Job table, marka hore ka soo tirtir Assign Job table') as msg;
else if exists(select * from employee_attendence where employee_attendence.emp_no=num) then
select concat(num,' waxoo la xariiraa Employee table, marka hore ka soo tirtir Employee table') as msg;
else
update employee set deleted=1 where emp_no=num;
select 'deleted success' as msg;
end if; end if;
else
select concat(num,' is not found ') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_single` (IN `num` INT)   begin
CREATE TEMPORARY TABLE statements as 
select e.emp_no ID, emp_name Employee_Name, sal_date Date, s.amount Dr, 0 Cr from employee e , salary_charge s , assjob a where e.emp_no=a.emp_no and s.asj_no=a.asj_no;
insert into statements
select e.emp_no ID, emp_name Employee_Name, sp.sal_date Date, 0 Dr, sp.amount Cr from employee e , salary_charge s , salary_payment sp , assjob a where e.emp_no=a.emp_no and s.asj_no=a.asj_no and s.sal_ch_no=sp.sal_ch_no;
set @bal=0;
set @no=0;
SELECT  @no:=@no+1 ID,Employee_Name, Date,Dr,Cr,@bal:=@bal+(Dr-Cr) Balance FROM statements where ID=num;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `employee_view` ()   begin
select emp_no ID, emp_name 'Employee Name', tell Tell, sex Sex, birth_date 'Birth Date', place_birth 'Place Birth', email Email, concat(a.district,' - ',a.village,' - ',a.area) address, r.res_name 'responsible Name' from address a , responsible r , employee e where e.add_no=a.add_no and e.res_no=r.res_no;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_charge_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select ex_ch_no ID, e.exp_name 'Expense Name', amount Amount, exp_date Date from expense e , expense_charge ec where ec.exp_no=e.exp_no and ec.exp_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_charge_pro` (IN `num` INT, IN `exp_no_sp` INT, IN `amount_sp` DOUBLE, IN `exp_date_sp` DATE, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from expense_charge where exp_no_sp=exp_no and amount_sp=amount and exp_date_sp=exp_date) then
select concat(exp_no_sp, amount_sp, exp_date_sp,' already exists') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar lama dalici karo")as msg;
elseif exp_date_sp>current_date() then
select concat(exp_date_sp,' waqtigaan lama gaarin') as msg;
elseif exp_date_sp<current_date() then
select concat(exp_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into expense_charge values(null, exp_no_sp, amount_sp, exp_date_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from expense_charge where ex_ch_no=num) then
update expense_charge set exp_no=exp_no_sp, amount=amount, exp_date=exp_date, us_no=us_no_sp where ex_ch_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from expense_charge where ex_ch_no=num) then
if exists(select * from expense_payment where expense_payment.ex_ch_no=num) then
select concat(num,' waxoo la xariiraa Expense Payment table, marka hore ka soo tirtir Expense Payment table') as msg;
else
#delete from expense_charge where ex_ch_no=num;
update expense_charge set deleted=1 where ex_ch_no=num;
select "delete success" as msg;
end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_charge_view` ()   begin
select ex_ch_no ID, e.exp_name 'Expense Name', amount Amount, exp_date Date from expense e , expense_charge ec , users u where ec.exp_no=e.exp_no and ec.us_no=u.us_no and ec.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_payment_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select exp_py_no ID, ex.exp_name 'Expense Name', e.amount Amount, a.acc_name 'Account Name', py_date Date from expense_charge ec , accounts a , expense_payment e , expense ex , users u where e.ex_ch_no=ec.ex_ch_no and e.acc_no=a.acc_no and ex.exp_no=ec.exp_no and u.us_no=e.us_no and e.py_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_payment_pro` (IN `num` INT, IN `ex_ch_no_sp` INT, IN `amount_sp` DOUBLE, IN `acc_no_sp` INT, IN `py_date_sp` DATE, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select acc_no, balance from accounts where acc_no=acc_no_sp and balance<amount_sp ) then
select concat(amount_sp,'haraagaaga kugu ma filno, marka hore lacag soo dhigo') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar malala bixi karo ")as msg;
elseif py_date_sp>current_date() then
select concat(py_date_sp,' waqtigaan lama gaarin') as msg;
elseif py_date_sp<current_date() then
select concat(py_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into expense_payment values(null, ex_ch_no_sp, amount_sp, acc_no_sp, py_date_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from expense_payment where exp_py_no=num) then
update expense_payment set ex_ch_no=ex_ch_no_sp, amount=amount, acc_no=acc_no_sp, py_date=py_date, us_no=us_no_sp where exp_py_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from expense_payment where exp_py_no=num) then
#delete from expense_payment where exp_py_no=num;
update expense_payment set deleted=1 where exp_py_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_payment_view` ()   begin
select exp_py_no ID, ex.exp_name 'Expense Name', e.amount Amount, a.acc_name 'Account Name', py_date Date from expense_charge ec , accounts a , expense_payment e , expense ex , users u where e.ex_ch_no=ec.ex_ch_no and e.acc_no=a.acc_no and ex.exp_no=ec.exp_no and u.us_no=e.us_no and e.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_pro` (IN `num` INT, IN `exp_name_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from expense where exp_name_sp=exp_name) then
select concat(exp_name_sp,' already exists') as msg;
else
insert into expense values(null, exp_name_sp, us_no_sp, 0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from expense where exp_no=num) then
update expense set exp_name=exp_name_sp, us_no=us_no_sp where exp_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from expense where exp_no=num) then
if exists(select * from expense_charge where expense_charge.exp_no=num) then
select concat(num,' waxoo la xariiraa Expense Charge table, marka hore ka soo tirtir Expense Charge table') as msg;
else
#delete from expense where exp_no=num;
update expense set deleted=1 where exp_no=num;
select "delete success" as msg;
end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `expense_view` ()   begin
select exp_no ID, exp_name 'Expense Name' from expense e , users u where u.us_no=e.us_no and e.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `inhritance_pro` (IN `num` INT, IN `inh_name_sp` VARCHAR(40), IN `inh_tell_sp` VARCHAR(40), IN `inh_relationship_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from inhritance where inh_name_sp=inh_name and inh_tell_sp=inh_tell and inh_relationship_sp=inh_relationship) then
select concat(inh_name_sp, inh_tell_sp, inh_relationship_sp,' already exists') as msg;
else
insert into inhritance values(null, inh_name_sp, inh_tell_sp, inh_relationship_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from inhritance where inh_no=num) then
update inhritance set inh_name=inh_name_sp, inh_tell=inh_tell_sp, inh_relationship=inh_relationship_sp, us_no=us_no_sp where inh_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from inhritance where inh_no=num) then
if exists(select * from customers where customers.inh_no=num) then
select concat(num,' waxoo la xariiraa customer table, marka hore ka soo tirtir customer table') as msg;
else
#delete from inhritance where inh_no=num;
update inhritance set deleted=1 where inh_no=num;
select "delete success" as msg;
end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `inhritance_view` ()   begin
select inh_no ID, inh_name 'inhritance Name', inh_tell 'inhritance Name', inh_relationship 'inhritance Relationship' from inhritance i ,users u where i.us_no=u.us_no and i.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `job_pro` (IN `num` INT, IN `job_name_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from job where job_name_sp=job_name) then
select concat(job_name_sp,' already exists') as msg;
else
insert into job values(null, job_name_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from job where job_no=num) then
update job set job_name=job_name_sp, us_no=us_no_sp where job_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from job where job_no=num) then
if exists(select * from assjob where assjob.job_no=num) then
select concat(num,' waxoo la xariiraa customer table, marka hore ka soo tirtir customer table') as msg;
else
#delete from job where job_no=num;
update job set deleted=1 where job_no=num;
select "delete success" as msg;
end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `job_view` ()   begin
select job_no ID, job_name 'Job Name' from job j , users u where j.us_no=u.us_no and j.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `responsible_pro` (IN `num` INT, IN `res_name_sp` VARCHAR(40), IN `res_tell_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from responsible where res_name_sp=res_name and res_tell_sp=res_tell) then
select concat(res_name_sp, res_tell_sp,' already exists') as msg;
else
insert into responsible values(null, res_name_sp, res_tell_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from responsible where res_no=num) then
update responsible set res_name=res_name_sp, res_tell=res_tell_sp, us_no=us_no_sp where res_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from responsible where res_no=num) then
if exists(select * from customers where customers.res_no=num) then
select concat(num,' waxoo la xariiraa customer table, marka hore ka soo tirtir customer table') as msg;
else
#delete from responsible where res_no=num;
update responsible set deleted=1 where res_no=num;
select "delete success" as msg;
end if;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `responsible_view` ()   begin
select res_no ID, res_name 'Responsible Name', res_tell 'Responsible Tell' from responsible r , users u where r.us_no=u.us_no and r.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_charge_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select sal_ch_no ID, a.asj_no 'Assjob ID', amount Amount, sal_date Date from assjob a , salary_charge s where s.asj_no=a.asj_no and s.sal_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_charge_pro` (IN `num` INT, IN `asj_no_sp` INT, IN `amount_sp` DOUBLE, IN `sal_date_sp` DATE, IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from salary_charge where asj_no_sp=asj_no and amount_Sp=amount and sal_date_sp=sal_date) then
select concat(asj_no_sp, amount_sp, sal_date_sp,' already exists') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar lama dhigi karo")as msg;
elseif sal_date_sp>current_date() then
select concat(sal_date_sp,' waqtigaan lama gaarin') as msg;
elseif sal_date_sp<current_date() then
select concat(sal_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into salary_charge values(null, asj_no_sp, amount_sp, sal_date_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from salary_charge where sal_ch_no=num) then
update salary_charge set asj_no=asj_no_sp, amount=amount, sal_date=sal_date, us_no=us_no_sp where sal_ch_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from salary_charge where sal_ch_no=num) then
#delete from salary_charge where sal_ch_no=num;
update salary_charge set deleted=1 where sal_ch_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_charge_view` ()   begin
select sal_ch_no ID, e.emp_name 'Employee Name', amount Amount, sal_date Date from assjob a , employee e , salary_charge s , users u where s.asj_no=a.asj_no and a.emp_no=e.emp_no and s.us_no=u.us_no and s.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_payment_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select sal_no ID, a.asj_no 'Assjob ID', s.sal_ch_no 'Salary Charge ID',sp.amount Amount, ac.acc_name 'Account Name', sp.sal_date Date, sp.description Description from assjob a , salary_charge s , salary_payment sp , accounts ac where sp.asj_no=a.asj_no and sp.sal_ch_no=s.sal_ch_no and sp.acc_no=ac.acc_no and sp.sal_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_payment_pro` (IN `num` INT, IN `asj_no_sp` INT, IN `sal_ch_no_sp` INT, IN `amount_sp` DOUBLE, IN `acc_no_sp` INT, IN `sal_date_sp` DATE, IN `description_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select acc_no, balance from accounts where acc_no=acc_no_sp and balance<amount_sp ) then
select concat(amount_sp,'haraagaaga kugu ma filno, marka hore lacag soo dhigo') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar malala bixi karo ")as msg;
elseif sal_date_sp>current_date() then
select concat(sal_date_sp,' waqtigaan lama gaarin') as msg;
elseif sal_date_sp<current_date() then
select concat(sal_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into salary_payment values(null, asj_no_sp, sal_ch_no_sp, amount_sp, acc_no_sp, sal_date_sp, description_sp, us_no_sp, 0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from salary_payment where sal_no=num) then
update salary_payment set asj_no=asj_no_sp, sal_ch_no=sal_ch_no_sp, amount=amount, acc_no=acc_no_sp , sal_date=sal_date, description=description_sp, us_no=us_no_sp where sal_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from salary_payment where sal_no=num) then
#delete from salary_payment where sal_no=num;
update salary_payment set deleted=1 where sal_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `salary_payment_view` ()   begin
select sal_no ID, e.emp_name 'Employee Name', s.amount 'Salary Charge Amount',sp.amount Amount, ac.acc_name 'Account Name', sp.sal_date Date, sp.description Description from assjob a , salary_charge s , salary_payment sp , employee e, accounts ac , users u where sp.asj_no=a.asj_no and sp.sal_ch_no=s.sal_ch_no and sp.acc_no=ac.acc_no and e.emp_no=a.emp_no and sal_no and sp.us_no=u.us_no and sp.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `temporarry_pro` (IN `cus_no_sp` INT, IN `pin_sp` INT)   BEGIN
insert into temporarry VALUES(null,null,cus_no_sp,CURRENT_DATE(),'0','New account',PIN_sp,null);
SELECT 'We regestred your request' as msg;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select tr_no ID, a1.acc_name 'From Account Name', a2.acc_name 'To Account Name', t.amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 , transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and t.tr_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_info` ()   begin
select t.tr_no ID, c1.name Sender, c2.name Receiver, t.amount Amount, t.description Description from transfer_account t , accounts a1, accounts a2 , customers c1 , customers c2 where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and c1.cus_no=a1.cus_no and c2.cus_no=a2.cus_no  ORDER by t.tr_date desc , t.tr_no desc limit 1;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_last_1` (IN `num` DOUBLE)   begin
select a1.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a1.acc_no=num ORDER by tr_date desc , tr_no desc limit 1;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_last_3` (IN `num` DOUBLE)   begin
select a1.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a1.acc_no=num ORDER by tr_date desc , tr_no desc limit 3;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_pro` (IN `num` INT, IN `from_acc_no_sp` INT, IN `to_acc_no_sp` INT, IN `amount_sp` DOUBLE, IN `tr_date_sp` DATE, IN `description_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
IF EXISTS(SELECT acc_no,balance FROM accounts WHERE from_acc_no_sp=acc_no AND balance<amount_sp)THEN 
select concat(amount_sp,'Haraaga kuguma dilno ,fadalan lacag dhigo') as msg;

elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar mala diri karo ")as msg;
elseif from_acc_no_sp=to_acc_no_sp then
select 'diraha loo diraha isku mid ma noqo karaan' as msg;
elseif tr_date_sp>current_date() then
select concat(tr_date_sp,' waqtigaan lama gaarin') as msg;
elseif tr_date_sp<current_date() then
select concat(tr_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into transfer_account values(null, from_acc_no_sp, to_acc_no_sp, amount_sp, tr_date_sp, description_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from transfer_account where tr_no=num) then
update transfer_account set f_acc_no=from_acc_no_sp, t_acc_no=to_acc_no_sp, amount=amount, tr_date=tr_date, description=description_sp, us_no=us_no_sp where tr_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from transfer_account where tr_no=num) then
#delete from transfer_account where tr_no=num;
update transfer_account set deleted=1 where tr_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_rec_1` (IN `num` DOUBLE)   begin
select a2.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a2.acc_no=num ORDER by tr_date desc , tr_no desc limit 1;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_rec_3` (IN `num` DOUBLE)   begin
select a2.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a2.acc_no=num ORDER by tr_date desc , tr_no desc limit 3;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_rec_all` (IN `num` DOUBLE)   begin
select a2.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a2.acc_no=num ORDER by tr_date desc , tr_no desc;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_rec_bet` (IN `num` DOUBLE, IN `d1` DATE, IN `d2` DATE)   begin
select a2.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a2.acc_no=num and tr_date between d1 and d2 ORDER by tr_date desc , tr_no desc;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_send_all` (IN `num` DOUBLE)   begin
select a1.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a1.acc_no=num ORDER by tr_date desc , tr_no desc;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_send_bet` (IN `num` DOUBLE, IN `d1` DATE, IN `d2` DATE)   begin
select a1.acc_no ID, a1.acc_name Sender, a2.acc_name Receiver, amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 ,  transfer_account t where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and a1.acc_no=num and tr_date between d1 and d2 ORDER by tr_date desc , tr_no desc;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `transfer_account_view` ()   begin
select tr_no ID, a1.acc_name 'From Account Name', a2.acc_name 'To Account Name', t.amount Amount, tr_date Date, t.description Description from accounts a1 , accounts a2 , transfer_account t , users u where t.f_acc_no=a1.acc_no and t.t_acc_no=a2.acc_no and t.tr_no and t.us_no=u.us_no and t.deleted=0;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `users_pro` (IN `num` INT, IN `fullname_sp` VARCHAR(40), IN `email_sp` VARCHAR(40), IN `tell_sp` VARCHAR(40), IN `username_sp` VARCHAR(40), IN `us_ty_no_sp` INT, IN `password_sp` VARCHAR(40), IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select * from users where username=username_sp) then 
select concat(username_sp,' already exists') as msg;
else
insert into users values(null, fullname_sp, email_sp, tell_sp, username_sp, us_ty_no_sp, password_sp,0);
select 'insert success' as msg;
end if;
when oper='update' then
if exists(select * from users where us_no=num) then
update users set username=username_sp, email=email_sp, tell=tell_sp, username=username_sp, us_ty_no=us_ty_no_sp, password=password_sp where us_no=num;
select 'update success' as msg;
else
select concat(num,' is not n=found') as msg;
end if;
when oper='delete' then
if exists(select * from users where us_no=num) then
update users set deleted=1 where us_no=num;
select 'delete success' as msg;
else
select concat(num,' is not n=found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `users_view` ()   begin
select us_no ID, fullname 'Full Name', email Email, tell Tell, username 'User Name', ut.usertype 'User Type', password Password from usertype ut , users u where u.us_ty_no=ut.us_ty_no;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `usertype_view` ()   begin
select us_ty_no, usertype from usertype;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `withdraw_bet` (IN `d1` DATE, IN `d2` DATE)   begin
select with_no ID, a.acc_name 'Account Name', w.amount Amount, with_date Date, w.description Description from accounts a , withdraw w where w.acc_no=a.acc_no and w.with_date between d1 and d2;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `withdraw_info` ()   begin
select with_no, a.acc_name 'Account Name', c.name 'Customer Name', c.tell 'Customer Tell', amount Amount, w.description Description from accounts a , customers c , withdraw w where a.cus_no=c.cus_no and a.acc_no=w.acc_no order by w.with_date, with_no desc limit 1;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `withdraw_pro` (IN `num` INT, IN `acc_no_sp` INT, IN `amount_sp` DOUBLE, IN `with_date_sp` DATE, IN `description_sp` VARCHAR(40), IN `us_no_sp` INT, IN `oper` VARCHAR(40))   begin
case
when oper='insert' then
if exists(select acc_no, balance from accounts where acc_no=acc_no_sp and balance<amount_sp ) then
select concat(amount_sp,' haraagaaga kugu ma filno, marka hore lacag soo dhigo') as msg;
elseif amount_sp<=0 then
select concat(amount_sp," zero iyo wax ka yar malala bixi karo ")as msg;
elseif with_date_sp>current_date() then
select concat(with_datee_sp,' waqtigaan lama gaarin') as msg;
elseif with_date_sp<current_date() then
select concat(with_date_sp,' waqtigaan waa la soo dhaafay') as msg;
else
insert into withdraw values(null, acc_no_sp, amount_sp, with_date_sp, description_sp, us_no_sp,0);
select "insert success" as msg;
end if;
when oper='update' then
if exists(select * from withdraw where with_no=num) then
update withdraw set acc_no=acc_no_sp, amount=amount, with_date=with_date, description=description_sp, us_no=us_no_sp where with_no=num;
select 'update success' as msg;
else
select concat(num,' is not found') as msg;
end if;
when oper='delete' then
if exists(select * from withdraw where with_no=num) then
#delete from withdraw where with_no=num;
update withdraw set deleted=1 where with_no=num;
select "delete success" as msg;
else
select concat(num,' is not found') as msg;
end if;
end case;
end$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `withdraw_view` ()   begin
select with_no ID, a.acc_name 'Account Name', w.amount Amount, with_date Date, w.description Description from accounts a , withdraw w , users u where w.acc_no=a.acc_no and w.with_no and  w.us_no=u.us_no and w.deleted=0;
end$$

--
-- Functions
--
CREATE DEFINER=`root`@`localhost` FUNCTION `read_balance` (`acc_no_sp` INT) RETURNS INT(11) NO SQL BEGIN
SELECT SUM(a.balance) into @balance FROM accounts a WHERE a.acc_no=acc_no_sp;

RETURN @balance;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `read_salary` () RETURNS INT(11) NO SQL BEGIN
SELECT SUM(a.salary) into @salary FROM assjob a;

RETURN @salary;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `acc_no` int(11) NOT NULL,
  `acc_name` varchar(40) NOT NULL,
  `cus_no` int(11) NOT NULL,
  `balance` double NOT NULL,
  `acc_date` date NOT NULL,
  `description` varchar(40) NOT NULL,
  `pin` int(11) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`acc_no`, `acc_name`, `cus_no`, `balance`, `acc_date`, `description`, `pin`, `us_no`, `deleted`) VALUES
(1, '001121', 1, 790, '2024-03-12', 'furid', 1212, 1, 0),
(2, '363232', 2, 3109, '2024-03-12', 'furid', 2212, 1, 0),
(3, '74632', 3, 980, '2024-03-13', 'furid', 2321, 2, 0),
(4, '727253', 4, 1610, '2024-03-13', 'furid', 6466, 1, 0),
(5, '83473', 5, 5080, '2024-03-13', 'furid', 5252, 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `add_no` int(11) NOT NULL,
  `district` varchar(40) NOT NULL,
  `village` varchar(40) NOT NULL,
  `area` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`add_no`, `district`, `village`, `area`, `us_no`, `deleted`) VALUES
(1, 'yaqshid', 'towfiq', 'shakti', 1, 0),
(2, 'karan', 'jamuuriyo', 'sarta koofiga', 1, 0),
(3, 'shibis', 'maanibooliyo', 'isgooska', 2, 0),
(4, 'yaqshid', 'toofiiq', 'jiiro garoob', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `assjob`
--

CREATE TABLE `assjob` (
  `asj_no` int(11) NOT NULL,
  `emp_no` int(11) NOT NULL,
  `job_no` int(11) NOT NULL,
  `salary` double NOT NULL,
  `ass_date` date NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assjob`
--

INSERT INTO `assjob` (`asj_no`, `emp_no`, `job_no`, `salary`, `ass_date`, `us_no`, `deleted`) VALUES
(1, 2, 1, 100, '2024-03-12', 1, 0),
(2, 3, 2, 200, '2024-03-13', 1, 0),
(3, 4, 3, 200, '2024-03-13', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `auto_increment`
--

CREATE TABLE `auto_increment` (
  `id_no` int(11) NOT NULL,
  `acc_name_value` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compliance_certificates`
--

CREATE TABLE `compliance_certificates` (
  `com_no` int(11) NOT NULL,
  `cus_no` int(11) NOT NULL,
  `com_date` date NOT NULL,
  `com_status` varchar(40) NOT NULL,
  `description` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `cus_no` int(11) NOT NULL,
  `name` varchar(40) NOT NULL,
  `tell` varchar(40) NOT NULL,
  `sex` enum('male','female') DEFAULT 'female',
  `birth_date` date NOT NULL,
  `place_birth` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `inh_no` int(11) DEFAULT NULL,
  `res_no` int(11) NOT NULL,
  `add_no` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `signature` varchar(100) NOT NULL,
  `passpord_no` varchar(40) DEFAULT NULL,
  `type` varchar(40) DEFAULT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`cus_no`, `name`, `tell`, `sex`, `birth_date`, `place_birth`, `email`, `inh_no`, `res_no`, `add_no`, `image`, `signature`, `passpord_no`, `type`, `us_no`, `deleted`) VALUES
(1, 'mohamed', '615401784', 'male', '2000-03-12', 'mogadisho', 'moahamed@gmail.com', 1, 1, 1, 'race.jpg', 'Seminar design-01 (1).jpg', '', '', 1, 0),
(2, 'abdi', '6166723', 'male', '2024-03-12', 'mogadisho', 'abdi@gmail.com', 1, 1, 1, 'united.jpg', 'kursi.jpeg', '63262', 'somali', 1, 0),
(3, 'istar', '612730335', 'female', '2000-03-13', 'mogadisho', 'istar@gmail.com', 3, 3, 3, '2.jpg', 'sig33.jpg', '7837832', 'somalia', 1, 0),
(4, 'admin', '619033732', 'male', '2024-03-13', 'mogadisho', 'ayuuby62@gmail.com', 1, 1, 3, '1.jpg', 'sig44.jpg', '37293', 'somalia', 1, 0),
(5, 'cali', '615479318', 'male', '2000-03-13', 'mogadisho', 'cali@gmail.com', 4, 4, 4, '1.jpg', 'sig22.jpg', '435345', 'somalia', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `deposit`
--

CREATE TABLE `deposit` (
  `dep_no` int(11) NOT NULL,
  `acc_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `dep_date` date NOT NULL,
  `description` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deposit`
--

INSERT INTO `deposit` (`dep_no`, `acc_no`, `amount`, `dep_date`, `description`, `us_no`, `deleted`) VALUES
(1, 1, 1000, '2024-03-12', 'dhigid', 1, 0),
(2, 3, 1000, '2024-03-13', 'dhigasho', 2, 0),
(3, 5, 100, '2024-03-13', 'dhigasho', 2, 0);

--
-- Triggers `deposit`
--
DELIMITER $$
CREATE TRIGGER `deposit` AFTER INSERT ON `deposit` FOR EACH ROW BEGIN
UPDATE accounts set accounts.balance=balance+new.amount WHERE
accounts.acc_no=new.acc_no;
end
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `emp_no` int(11) NOT NULL,
  `emp_name` varchar(40) NOT NULL,
  `tell` varchar(40) NOT NULL,
  `sex` enum('male','female') DEFAULT 'female',
  `birth_date` date NOT NULL,
  `place_birth` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `add_no` int(11) NOT NULL,
  `res_no` int(11) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`emp_no`, `emp_name`, `tell`, `sex`, `birth_date`, `place_birth`, `email`, `add_no`, `res_no`, `us_no`, `deleted`) VALUES
(2, 'dayah', '615185152', 'male', '2000-03-12', 'mogadisho', 'dayah@gmail.com', 1, 1, 1, 0),
(3, 'ayub', '615401784', 'male', '2000-03-13', 'mogadisho', 'ayuuby62@gmail.com', 3, 2, 2, 0),
(4, 'isxaaq', '615452663', 'male', '2000-03-13', 'mogadisho', 'isxaaq@gmail.com', 4, 2, 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `employee_attendence`
--

CREATE TABLE `employee_attendence` (
  `emp_att_no` int(11) NOT NULL,
  `emp_no` int(11) NOT NULL,
  `att_date` date NOT NULL,
  `time_in` time NOT NULL,
  `time_out` time NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_attendence`
--

INSERT INTO `employee_attendence` (`emp_att_no`, `emp_no`, `att_date`, `time_in`, `time_out`, `us_no`, `deleted`) VALUES
(1, 2, '2024-03-12', '08:00:00', '17:00:00', 1, 0),
(2, 3, '2024-03-13', '08:01:00', '17:00:00', 2, 0),
(3, 4, '2024-03-13', '08:01:00', '17:00:00', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `expense`
--

CREATE TABLE `expense` (
  `exp_no` int(11) NOT NULL,
  `exp_name` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense`
--

INSERT INTO `expense` (`exp_no`, `exp_name`, `us_no`, `deleted`) VALUES
(1, 'biyo', 1, 0),
(2, 'koronto', 2, 0),
(3, 'mushar', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `expense_charge`
--

CREATE TABLE `expense_charge` (
  `ex_ch_no` int(11) NOT NULL,
  `exp_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `exp_date` date NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_charge`
--

INSERT INTO `expense_charge` (`ex_ch_no`, `exp_no`, `amount`, `exp_date`, `us_no`, `deleted`) VALUES
(1, 1, 10, '2024-03-12', 1, 0),
(2, 3, 200, '2024-03-13', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `expense_payment`
--

CREATE TABLE `expense_payment` (
  `exp_py_no` int(11) NOT NULL,
  `ex_ch_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `acc_no` int(11) NOT NULL,
  `py_date` date NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_payment`
--

INSERT INTO `expense_payment` (`exp_py_no`, `ex_ch_no`, `amount`, `acc_no`, `py_date`, `us_no`, `deleted`) VALUES
(1, 1, 10, 1, '2024-03-12', 1, 0),
(2, 2, 200, 4, '2024-03-13', 1, 0);

--
-- Triggers `expense_payment`
--
DELIMITER $$
CREATE TRIGGER `expense_payment` AFTER INSERT ON `expense_payment` FOR EACH ROW BEGIN
UPDATE accounts set balance=balance-new.amount where acc_no=new.acc_no;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `inhritance`
--

CREATE TABLE `inhritance` (
  `inh_no` int(11) NOT NULL,
  `inh_name` varchar(40) NOT NULL,
  `inh_tell` varchar(40) NOT NULL,
  `inh_relationship` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inhritance`
--

INSERT INTO `inhritance` (`inh_no`, `inh_name`, `inh_tell`, `inh_relationship`, `us_no`, `deleted`) VALUES
(1, 'ayub', '619033732', 'amino', 1, 0),
(2, 'abdi', '615427373', 'cali', 1, 0),
(3, 'mandeeq', '614139376', 'nuuro', 2, 0),
(4, 'istar', '612730335', 'amino', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

CREATE TABLE `job` (
  `job_no` int(11) NOT NULL,
  `job_name` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job`
--

INSERT INTO `job` (`job_no`, `job_name`, `us_no`, `deleted`) VALUES
(1, 'Delveloper', 1, 0),
(2, 'officer', 2, 0),
(3, 'waardiye', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `responsible`
--

CREATE TABLE `responsible` (
  `res_no` int(11) NOT NULL,
  `res_name` varchar(40) NOT NULL,
  `res_tell` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `responsible`
--

INSERT INTO `responsible` (`res_no`, `res_name`, `res_tell`, `us_no`, `deleted`) VALUES
(1, 'hassan', '615518996', 1, 0),
(2, 'istar', '612730335', 1, 0),
(3, 'ibraahim', '615735033', 2, 0),
(4, 'abdi qadir', '618865888', 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `salary_charge`
--

CREATE TABLE `salary_charge` (
  `sal_ch_no` int(11) NOT NULL,
  `asj_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `sal_date` date NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_charge`
--

INSERT INTO `salary_charge` (`sal_ch_no`, `asj_no`, `amount`, `sal_date`, `us_no`, `deleted`) VALUES
(1, 1, 100, '2024-03-12', 1, 0),
(2, 1, 100, '2024-04-03', 1, 0),
(3, 2, 200, '2024-04-03', 1, 0),
(4, 3, 200, '2024-04-03', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `salary_payment`
--

CREATE TABLE `salary_payment` (
  `sal_no` int(11) NOT NULL,
  `asj_no` int(11) NOT NULL,
  `sal_ch_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `acc_no` int(11) DEFAULT NULL,
  `sal_date` date NOT NULL,
  `description` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salary_payment`
--

INSERT INTO `salary_payment` (`sal_no`, `asj_no`, `sal_ch_no`, `amount`, `acc_no`, `sal_date`, `description`, `us_no`, `deleted`) VALUES
(1, 1, 1, 100, 1, '2024-03-12', 'dirid', 1, 0),
(2, 3, 4, 200, 4, '2024-03-13', 'mushaar bixin', 1, 0);

--
-- Triggers `salary_payment`
--
DELIMITER $$
CREATE TRIGGER `salary` AFTER INSERT ON `salary_payment` FOR EACH ROW BEGIN
UPDATE accounts set balance=balance-new.amount where acc_no=new.acc_no;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `temporarry`
--

CREATE TABLE `temporarry` (
  `acc_no` int(11) NOT NULL,
  `acc_name` varchar(50) NOT NULL,
  `cus_no` int(11) NOT NULL,
  `acc_date` date NOT NULL,
  `balance` double NOT NULL,
  `description` varchar(40) NOT NULL,
  `pin` varchar(40) NOT NULL,
  `creater_no` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `temporarry`
--
DELIMITER $$
CREATE TRIGGER `auto` BEFORE INSERT ON `temporarry` FOR EACH ROW begin
 SET NEW.acc_name = (SELECT acc_name_value FROM auto_increment WHERE id_no = 1);
    UPDATE auto_increment SET acc_name_value = acc_name_value + 1 WHERE id_no = 1;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_account`
--

CREATE TABLE `transfer_account` (
  `tr_no` int(11) NOT NULL,
  `f_acc_no` int(11) NOT NULL,
  `t_acc_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `tr_date` date NOT NULL,
  `description` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transfer_account`
--

INSERT INTO `transfer_account` (`tr_no`, `f_acc_no`, `t_acc_no`, `amount`, `tr_date`, `description`, `us_no`, `deleted`) VALUES
(1, 1, 2, 100, '2024-03-12', 'dirid', 1, 0),
(2, 2, 1, 1, '2024-03-12', 'dirid', 1, 0),
(3, 3, 2, 10, '2024-03-13', 'dirid', 1, 0),
(4, 5, 4, 10, '2024-03-13', 'dirid', 1, 0),
(5, 4, 2, 3000, '2024-03-16', 'dirid', 1, 0),
(6, 4, 5, 5000, '2024-03-16', 'dirid', 1, 0);

--
-- Triggers `transfer_account`
--
DELIMITER $$
CREATE TRIGGER `reciver` AFTER INSERT ON `transfer_account` FOR EACH ROW BEGIN
UPDATE accounts set accounts.balance=balance+new.amount WHERE
accounts.acc_no=new.t_acc_no;
end
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `sender` AFTER INSERT ON `transfer_account` FOR EACH ROW BEGIN
UPDATE accounts set accounts.balance=balance-new.amount WHERE
accounts.acc_no=new.f_acc_no;
end
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `us_no` int(11) NOT NULL,
  `fullname` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `tell` varchar(40) NOT NULL,
  `username` varchar(40) NOT NULL,
  `us_ty_no` int(11) NOT NULL,
  `password` varchar(40) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0,
  `otp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`us_no`, `fullname`, `email`, `tell`, `username`, `us_ty_no`, `password`, `deleted`, `otp`) VALUES
(1, 'ayub hassan', 'ayuuby62@gmail.com', '619033732', 'ayub', 1, '321', 0, ''),
(2, 'gur_guurte', 'ayubhassanmuse@gmail.com', '615401784', 'gur', 2, '212', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `usertype`
--

CREATE TABLE `usertype` (
  `us_ty_no` int(11) NOT NULL,
  `usertype` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usertype`
--

INSERT INTO `usertype` (`us_ty_no`, `usertype`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `user_customer`
--

CREATE TABLE `user_customer` (
  `us_cus_no` int(11) NOT NULL,
  `cus_no` int(11) NOT NULL,
  `username` varchar(40) NOT NULL,
  `cus_password` varchar(40) NOT NULL,
  `conform_password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `with_no` int(11) NOT NULL,
  `acc_no` int(11) NOT NULL,
  `amount` double NOT NULL,
  `with_date` date NOT NULL,
  `description` varchar(40) NOT NULL,
  `us_no` int(11) NOT NULL,
  `deleted` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdraw`
--

INSERT INTO `withdraw` (`with_no`, `acc_no`, `amount`, `with_date`, `description`, `us_no`, `deleted`) VALUES
(1, 1, 1, '2024-03-12', 'bixid', 1, 0),
(2, 3, 10, '2024-03-13', 'la bixid', 2, 0),
(3, 5, 10, '2024-03-13', 'la bixid', 2, 0);

--
-- Triggers `withdraw`
--
DELIMITER $$
CREATE TRIGGER `withdraw` AFTER INSERT ON `withdraw` FOR EACH ROW BEGIN
UPDATE accounts set accounts.balance=balance-new.amount WHERE
accounts.acc_no=new.acc_no;
end
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`acc_no`),
  ADD KEY `index_acc` (`acc_name`,`acc_date`,`balance`,`description`,`pin`),
  ADD KEY `con_fk_acc` (`cus_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`add_no`),
  ADD KEY `index_add` (`district`,`village`,`area`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `assjob`
--
ALTER TABLE `assjob`
  ADD PRIMARY KEY (`asj_no`),
  ADD KEY `index_asj` (`salary`,`ass_date`),
  ADD KEY `con_fk1_asj` (`emp_no`),
  ADD KEY `con_fk2_asj` (`job_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `auto_increment`
--
ALTER TABLE `auto_increment`
  ADD PRIMARY KEY (`id_no`),
  ADD KEY `index_id` (`acc_name_value`);

--
-- Indexes for table `compliance_certificates`
--
ALTER TABLE `compliance_certificates`
  ADD PRIMARY KEY (`com_no`),
  ADD KEY `index_com` (`com_date`,`com_status`,`description`),
  ADD KEY `con_fk_com` (`cus_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`cus_no`),
  ADD KEY `index_cus` (`name`,`tell`,`email`,`sex`,`passpord_no`,`type`),
  ADD KEY `cons_fk1_cus` (`inh_no`),
  ADD KEY `cons_fk2_cus` (`res_no`),
  ADD KEY `cons_fk3_cus` (`add_no`);

--
-- Indexes for table `deposit`
--
ALTER TABLE `deposit`
  ADD PRIMARY KEY (`dep_no`),
  ADD KEY `index_dep` (`amount`,`dep_date`,`description`),
  ADD KEY `con_fk_dep` (`acc_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`emp_no`),
  ADD KEY `index_emp` (`emp_name`,`tell`,`sex`,`birth_date`,`place_birth`,`email`),
  ADD KEY `cons_fk1_emp` (`add_no`),
  ADD KEY `cons_fk2_emp` (`res_no`);

--
-- Indexes for table `employee_attendence`
--
ALTER TABLE `employee_attendence`
  ADD PRIMARY KEY (`emp_att_no`),
  ADD KEY `index_emp_att` (`att_date`,`time_in`,`time_out`),
  ADD KEY `emp_no` (`emp_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `expense`
--
ALTER TABLE `expense`
  ADD PRIMARY KEY (`exp_no`),
  ADD KEY `index_exp` (`exp_name`);

--
-- Indexes for table `expense_charge`
--
ALTER TABLE `expense_charge`
  ADD PRIMARY KEY (`ex_ch_no`),
  ADD KEY `index_ex_ch` (`amount`,`exp_date`),
  ADD KEY `con_fk_ex_ch` (`exp_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `expense_payment`
--
ALTER TABLE `expense_payment`
  ADD PRIMARY KEY (`exp_py_no`),
  ADD KEY `index_py` (`amount`,`py_date`),
  ADD KEY `con_fk1_py` (`ex_ch_no`),
  ADD KEY `con_fk2_py` (`acc_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `inhritance`
--
ALTER TABLE `inhritance`
  ADD PRIMARY KEY (`inh_no`),
  ADD KEY `index_inh` (`inh_name`,`inh_tell`,`inh_relationship`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `job`
--
ALTER TABLE `job`
  ADD PRIMARY KEY (`job_no`),
  ADD KEY `index_job` (`job_name`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `responsible`
--
ALTER TABLE `responsible`
  ADD PRIMARY KEY (`res_no`),
  ADD KEY `index_res` (`res_name`,`res_tell`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `salary_charge`
--
ALTER TABLE `salary_charge`
  ADD PRIMARY KEY (`sal_ch_no`),
  ADD KEY `index_sal` (`amount`,`sal_date`),
  ADD KEY `con_fk_sal_ch` (`asj_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `salary_payment`
--
ALTER TABLE `salary_payment`
  ADD PRIMARY KEY (`sal_no`),
  ADD KEY `index_sala` (`amount`,`sal_date`),
  ADD KEY `con_fk1_sala` (`asj_no`),
  ADD KEY `con_fk2_sala` (`sal_ch_no`),
  ADD KEY `con_fk3_sala` (`acc_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `temporarry`
--
ALTER TABLE `temporarry`
  ADD PRIMARY KEY (`acc_no`),
  ADD KEY `index_tep` (`description`,`pin`,`creater_no`,`acc_date`,`balance`),
  ADD KEY `con_fk2_accc` (`cus_no`);

--
-- Indexes for table `transfer_account`
--
ALTER TABLE `transfer_account`
  ADD PRIMARY KEY (`tr_no`),
  ADD KEY `index_tr` (`amount`,`tr_date`,`description`),
  ADD KEY `cons_fk1_tr` (`f_acc_no`),
  ADD KEY `cons_fk2_tr` (`t_acc_no`),
  ADD KEY `us_no` (`us_no`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`us_no`),
  ADD KEY `index_us` (`fullname`,`email`,`tell`,`username`,`us_ty_no`,`password`),
  ADD KEY `us_ty_no` (`us_ty_no`);

--
-- Indexes for table `usertype`
--
ALTER TABLE `usertype`
  ADD PRIMARY KEY (`us_ty_no`),
  ADD KEY `index_ust` (`usertype`);

--
-- Indexes for table `user_customer`
--
ALTER TABLE `user_customer`
  ADD PRIMARY KEY (`us_cus_no`),
  ADD KEY `index_us_cur` (`username`,`cus_password`,`conform_password`),
  ADD KEY `con_fk2_us_cus` (`cus_no`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`with_no`),
  ADD KEY `index_with` (`amount`,`with_date`,`description`),
  ADD KEY `con_fk_with` (`acc_no`),
  ADD KEY `us_no` (`us_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `acc_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `add_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `assjob`
--
ALTER TABLE `assjob`
  MODIFY `asj_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `auto_increment`
--
ALTER TABLE `auto_increment`
  MODIFY `id_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `compliance_certificates`
--
ALTER TABLE `compliance_certificates`
  MODIFY `com_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `cus_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deposit`
--
ALTER TABLE `deposit`
  MODIFY `dep_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `emp_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `employee_attendence`
--
ALTER TABLE `employee_attendence`
  MODIFY `emp_att_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense`
--
ALTER TABLE `expense`
  MODIFY `exp_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_charge`
--
ALTER TABLE `expense_charge`
  MODIFY `ex_ch_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `expense_payment`
--
ALTER TABLE `expense_payment`
  MODIFY `exp_py_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `inhritance`
--
ALTER TABLE `inhritance`
  MODIFY `inh_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `job`
--
ALTER TABLE `job`
  MODIFY `job_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `responsible`
--
ALTER TABLE `responsible`
  MODIFY `res_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `salary_charge`
--
ALTER TABLE `salary_charge`
  MODIFY `sal_ch_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `salary_payment`
--
ALTER TABLE `salary_payment`
  MODIFY `sal_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `temporarry`
--
ALTER TABLE `temporarry`
  MODIFY `acc_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transfer_account`
--
ALTER TABLE `transfer_account`
  MODIFY `tr_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `us_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `usertype`
--
ALTER TABLE `usertype`
  MODIFY `us_ty_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_customer`
--
ALTER TABLE `user_customer`
  MODIFY `us_cus_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `with_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk_acc` FOREIGN KEY (`cus_no`) REFERENCES `customers` (`cus_no`) ON UPDATE CASCADE;

--
-- Constraints for table `address`
--
ALTER TABLE `address`
  ADD CONSTRAINT `address_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `assjob`
--
ALTER TABLE `assjob`
  ADD CONSTRAINT `assjob_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk1_asj` FOREIGN KEY (`emp_no`) REFERENCES `employee` (`emp_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk2_asj` FOREIGN KEY (`job_no`) REFERENCES `job` (`job_no`) ON UPDATE CASCADE;

--
-- Constraints for table `compliance_certificates`
--
ALTER TABLE `compliance_certificates`
  ADD CONSTRAINT `compliance_certificates_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk_com` FOREIGN KEY (`cus_no`) REFERENCES `customers` (`cus_no`) ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `cons_fk1_cus` FOREIGN KEY (`inh_no`) REFERENCES `inhritance` (`inh_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `cons_fk2_cus` FOREIGN KEY (`res_no`) REFERENCES `responsible` (`res_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `cons_fk3_cus` FOREIGN KEY (`add_no`) REFERENCES `address` (`add_no`) ON UPDATE CASCADE;

--
-- Constraints for table `deposit`
--
ALTER TABLE `deposit`
  ADD CONSTRAINT `con_fk_dep` FOREIGN KEY (`acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `deposit_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `cons_fk1_emp` FOREIGN KEY (`add_no`) REFERENCES `address` (`add_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `cons_fk2_emp` FOREIGN KEY (`res_no`) REFERENCES `responsible` (`res_no`) ON UPDATE CASCADE;

--
-- Constraints for table `employee_attendence`
--
ALTER TABLE `employee_attendence`
  ADD CONSTRAINT `employee_attendence_ibfk_1` FOREIGN KEY (`emp_no`) REFERENCES `employee` (`emp_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `employee_attendence_ibfk_2` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `expense_charge`
--
ALTER TABLE `expense_charge`
  ADD CONSTRAINT `con_fk_ex_ch` FOREIGN KEY (`exp_no`) REFERENCES `expense` (`exp_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `expense_charge_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `expense_payment`
--
ALTER TABLE `expense_payment`
  ADD CONSTRAINT `con_fk1_py` FOREIGN KEY (`ex_ch_no`) REFERENCES `expense_charge` (`ex_ch_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk2_py` FOREIGN KEY (`acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `expense_payment_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `inhritance`
--
ALTER TABLE `inhritance`
  ADD CONSTRAINT `inhritance_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `job`
--
ALTER TABLE `job`
  ADD CONSTRAINT `job_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`);

--
-- Constraints for table `responsible`
--
ALTER TABLE `responsible`
  ADD CONSTRAINT `responsible_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `salary_charge`
--
ALTER TABLE `salary_charge`
  ADD CONSTRAINT `con_fk_sal_ch` FOREIGN KEY (`asj_no`) REFERENCES `assjob` (`asj_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `salary_charge_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `salary_payment`
--
ALTER TABLE `salary_payment`
  ADD CONSTRAINT `con_fk1_sala` FOREIGN KEY (`asj_no`) REFERENCES `assjob` (`asj_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk2_sala` FOREIGN KEY (`sal_ch_no`) REFERENCES `salary_charge` (`sal_ch_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `con_fk3_sala` FOREIGN KEY (`acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `salary_payment_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `temporarry`
--
ALTER TABLE `temporarry`
  ADD CONSTRAINT `con_fk2_accc` FOREIGN KEY (`cus_no`) REFERENCES `customers` (`cus_no`) ON UPDATE CASCADE;

--
-- Constraints for table `transfer_account`
--
ALTER TABLE `transfer_account`
  ADD CONSTRAINT `cons_fk1_tr` FOREIGN KEY (`f_acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `cons_fk2_tr` FOREIGN KEY (`t_acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `transfer_account_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`us_ty_no`) REFERENCES `usertype` (`us_ty_no`) ON UPDATE CASCADE;

--
-- Constraints for table `user_customer`
--
ALTER TABLE `user_customer`
  ADD CONSTRAINT `con_fk2_us_cus` FOREIGN KEY (`cus_no`) REFERENCES `customers` (`cus_no`) ON UPDATE CASCADE;

--
-- Constraints for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD CONSTRAINT `con_fk_with` FOREIGN KEY (`acc_no`) REFERENCES `accounts` (`acc_no`) ON UPDATE CASCADE,
  ADD CONSTRAINT `withdraw_ibfk_1` FOREIGN KEY (`us_no`) REFERENCES `users` (`us_no`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
