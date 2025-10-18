 -- Create trigger on table Employee_Demo for Insert statement
CREATE TRIGGER trgAfterInsertTM_NASABAH on TM_NASABAH
FOR INSERT
AS DECLARE
	@S_KODE_APP VARCHAR (6),
	@S_IDPEL VARCHAR (50),
	@S_NOREK VARCHAR (50),
	@S_NAMA VARCHAR (50),
	@S_NEXTPROCESSDATE VARCHAR (8),
	
	@S_HPNOTIF VARCHAR (50),
	@N_STSRECORD smallint, 
	@S_CABANG VARCHAR (5), 
	@S_USERINPUT VARCHAR(50),
	@S_TGLINPUT VARCHAR(8), 
	
	@S_WAKTUINPUT VARCHAR(6), 
	@S_USERAUTH VARCHAR(50), 
	@S_TGLAUTH VARCHAR(8), 
	@S_WAKTUAUTH VARCHAR(6), 
	@S_LASTUPDATEUSER VARCHAR(50),
	
	@D_LASTUPDATE datetime,  
	@S_KETERANGAN VARCHAR(100), 
	@S_HISTORY_ACTION VARCHAR(50);

select @S_KODE_APP=i.S_KODE_APP from inserted i;
select @S_IDPEL=i.S_IDPEL from inserted i;
select @S_NOREK=i.S_NOREK from inserted i;
select @S_NAMA=i.S_NAMA from inserted i;
select @S_NEXTPROCESSDATE=i.S_NEXTPROCESSDATE from inserted i;

select @S_HPNOTIF=i.S_HPNOTIF from inserted i;
select @N_STSRECORD=i.N_STSRECORD from inserted i;
select @S_CABANG=i.S_CABANG from inserted i;
select @S_USERINPUT=i.S_USERINPUT from inserted i;
select @S_TGLINPUT=i.S_TGLINPUT from inserted i;

select @S_WAKTUINPUT=i.S_WAKTUINPUT from inserted i;
select @S_USERAUTH=i.S_USERAUTH from inserted i;
select @S_TGLAUTH=i.S_TGLAUTH from inserted i;
select @S_WAKTUAUTH=i.S_WAKTUAUTH from inserted i;
select @S_LASTUPDATEUSER=i.S_LASTUPDATEUSER from inserted i;

select @D_LASTUPDATE=i.D_LASTUPDATE from inserted i;
select @S_KETERANGAN=i.S_KETERANGAN from inserted i;
set @S_HISTORY_ACTION='penambahan dari proses Insert';

INSERT INTO TL_NASABAH (
	S_KODE_APP,
	S_IDPEL,
	S_NOREK,
	S_NAMA,
	S_NEXTPROCESSDATE,
	
	S_HPNOTIF,
	N_STSRECORD,
	S_CABANG,
	S_USERINPUT,
	S_TGLINPUT,
	
	S_WAKTUINPUT,
	S_USERAUTH,
	S_TGLAUTH,
	S_WAKTUAUTH,
	S_LASTUPDATEUSER,
	
	D_LASTUPDATE,
	S_KETERANGAN,
	S_HISTORY_ACTION
	
)
VALUES
	(
	@S_KODE_APP,
	@S_IDPEL,
	@S_NOREK,
	@S_NAMA,
	@S_NEXTPROCESSDATE,
	
	@S_HPNOTIF,
	@N_STSRECORD,
	@S_CABANG,
	@S_USERINPUT,
	@S_TGLINPUT,
	
	@S_WAKTUINPUT,
	@S_USERAUTH,
	@S_TGLAUTH,
	@S_WAKTUAUTH,
	@S_LASTUPDATEUSER,
	
	@D_LASTUPDATE,
	@S_KETERANGAN,
	@S_HISTORY_ACTION
	) ;
PRINT 'AFTER INSERT trigger fired.'
--Output will be 