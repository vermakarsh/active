use publication;
update faculty_activities set status= 'terminate' where target_date < current_date;