 -- Create trigger on table Employee_Demo for Insert statement
CREATE TRIGGER trgAfterInsertTM_NASABAH_SMS on TM_NASABAH_SMS
FOR INSERT
AS DECLARE
	@N_ID_NASABAH_SMS INT,
	@N_JENIS_SMS tinyint,
	@S_NOREK VARCHAR (100),
	@N_NAMA_CABANG VARCHAR (75),
	@S_BRANCH VARCHAR (5),
	
	@N_NAMA_NASABAH VARCHAR (50),
	@N_JENISTRANSAKSI tinyint, 
	@ID_NOMINALTRANSAKSI tinyint, 
	@N_NO_HP VARCHAR(50), 
	@S_USERINPUT VARCHAR(50), 
	-- ditambahkan dari sini
	@S_TANGGAL_UPDATE date, 
	@S_WAKTU_UPDATE VARCHAR(50), 
	@S_USER_UPDATE VARCHAR(50), 
	@S_USERAUTH_UPDATE VARCHAR(50), 
	@S_TANGGALAUTH_UPDATE date, 
	
	@S_WAKTUAUTH_UPDATE VARCHAR(50), 
	-- berakhir di sini
	@S_WAKTUINPUT VARCHAR(50), 
	@S_USERAUTH VARCHAR(50), 
	@S_TANGGALAUTH date, 
	@S_WAKTUAUTH VARCHAR(50), 
	@N_STATUS tinyint,
	@S_HISTORY_ACTION VARCHAR(50);

select @N_ID_NASABAH_SMS=i.N_ID_NASABAH_SMS from inserted i;
select @N_JENIS_SMS=i.N_JENIS_SMS from inserted i;
select @S_NOREK=i.S_NOREK from inserted i;
select @N_NAMA_CABANG=i.N_NAMA_CABANG from inserted i;
select @S_BRANCH=i.S_BRANCH from inserted i;

select @N_NAMA_NASABAH=i.N_NAMA_NASABAH from inserted i;
select @N_JENISTRANSAKSI=i.N_JENISTRANSAKSI from inserted i;
select @ID_NOMINALTRANSAKSI=i.ID_NOMINALTRANSAKSI from inserted i;
select @N_NO_HP=i.N_NO_HP from inserted i;
select @S_USERINPUT=i.S_USERINPUT from inserted i;
-- ditambahkan dari sini
select @S_TANGGAL_UPDATE=i.S_TANGGAL_UPDATE from inserted i;
select @S_WAKTU_UPDATE=i.S_WAKTU_UPDATE from inserted i;
select @S_USER_UPDATE=i.S_USER_UPDATE from inserted i;
select @S_USERAUTH_UPDATE=i.S_USERAUTH_UPDATE from inserted i;
select @S_TANGGALAUTH_UPDATE=i.S_TANGGALAUTH_UPDATE from inserted i;

select @S_WAKTUAUTH_UPDATE=i.S_WAKTUAUTH_UPDATE from inserted i;
-- berakhir di sini
select @S_WAKTUINPUT=i.S_WAKTUINPUT from inserted i;
select @S_USERAUTH=i.S_USERAUTH from inserted i;
select @S_TANGGALAUTH=i.S_TANGGALAUTH from inserted i;
select @S_WAKTUAUTH=i.S_WAKTUAUTH from inserted i;
select @N_STATUS=i.N_STATUS from inserted i;

set @S_HISTORY_ACTION='1';

INSERT INTO TH_NASABAH_SMS (
	N_ID_NASABAH_SMS,
	N_JENIS_SMS,
	S_NOREK,
	N_NAMA_CABANG,
	S_BRANCH,
	
	N_NAMA_NASABAH,
	N_JENISTRANSAKSI,
	ID_NOMINALTRANSAKSI,
	N_NO_HP,
	S_USERINPUT,
	-- ditambahkan dari sini
	S_TANGGAL_UPDATE,
	S_WAKTU_UPDATE,
	S_USER_UPDATE,
	S_USERAUTH_UPDATE,
	S_TANGGALAUTH_UPDATE,
	
	S_WAKTUAUTH_UPDATE,
	-- berakhir di sini
	S_WAKTUINPUT,
	S_USERAUTH,
	S_TANGGALAUTH,
	S_WAKTUAUTH,
	N_STATUS,
	S_HISTORY_ACTION
	
)
VALUES
	(
	@N_ID_NASABAH_SMS,
	@N_JENIS_SMS,
	@S_NOREK,
	@N_NAMA_CABANG,
	@S_BRANCH,
	
	@N_NAMA_NASABAH,
	@N_JENISTRANSAKSI,
	@ID_NOMINALTRANSAKSI,
	@N_NO_HP,
	@S_USERINPUT,
	-- ditambahkan dari sini
	@S_TANGGAL_UPDATE,
	@S_WAKTU_UPDATE,
	@S_USER_UPDATE,
	@S_USERAUTH_UPDATE,
	@S_TANGGALAUTH_UPDATE,
	
	@S_WAKTUAUTH_UPDATE,
	-- berakhir di sini
	@S_WAKTUINPUT,
	@S_USERAUTH,
	@S_TANGGALAUTH,
	@S_WAKTUAUTH,
	@N_STATUS,
	@S_HISTORY_ACTION
	) ;
PRINT 'AFTER INSERT trigger fired.'
--Output will be 