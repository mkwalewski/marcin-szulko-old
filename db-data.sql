--CORE DATA
INSERT INTO `ms_roles` VALUES (NULL,"admin","Zarządzanie Użytkownikami","Przeglądanie","ROLE_USERS_VIEW",5);
INSERT INTO `ms_roles` VALUES (NULL,"admin","Zarządzanie Użytkownikami","Dodawanie","ROLE_USERS_ADD",10);
INSERT INTO `ms_roles` VALUES (NULL,"admin","Zarządzanie Użytkownikami","Edycja","ROLE_USERS_EDIT",15);
INSERT INTO `ms_roles` VALUES (NULL,"admin","Zarządzanie Użytkownikami","Prawa","ROLE_USERS_EDIT_ROLES",20);
INSERT INTO `ms_roles` VALUES (NULL,"admin","Zarządzanie Użytkownikami","Usuwanie","ROLE_USERS_DELETE",25);
INSERT INTO `ms_roles` VALUES (NULL,"user","Pacjenci","Przeglądanie","ROLE_PATIENTS_VIEW",100);
INSERT INTO `ms_roles` VALUES (NULL,"user","Pacjenci","Pokaż","ROLE_PATIENTS_SHOW",105);
INSERT INTO `ms_roles` VALUES (NULL,"user","Pacjenci","Dodawanie","ROLE_PATIENTS_ADD",110);
INSERT INTO `ms_roles` VALUES (NULL,"user","Pacjenci","Edycja","ROLE_PATIENTS_EDIT",115);
INSERT INTO `ms_roles` VALUES (NULL,"user","Pacjenci","Usuwanie","ROLE_PATIENTS_DELETE",120);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Przeglądanie","ROLE_VISITS_VIEW",200);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Dodawanie","ROLE_VISITS_ADD",205);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Edycja","ROLE_VISITS_EDIT",210);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Usuwanie","ROLE_VISITS_DELETE",215);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Załącznik","ROLE_VISITS_IMG",220);
INSERT INTO `ms_roles` VALUES (NULL,"user","Wizyty","Usuwanie załącznika","ROLE_VISITS_DELETE_IMG",225);