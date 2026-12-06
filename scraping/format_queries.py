import csv as csv

coursesCSV = open("scraping/results/courses.csv")
courses = list(csv.DictReader(coursesCSV))
satisfiesCSV = open("scraping/results/satisfies.csv")
satisfies = list(csv.DictReader(satisfiesCSV))

departmentInsertion = set(())
courseInsertion = set(())
satisfiesInsertion = set(())  

# insert into department
with open("scraping/queries.txt", "w", encoding="utf-8") as file:
  for course in courses:
    # departments
    deptID = course["Course_Code"].split(" ")[0]
    departmentInsertion.add(f"insert or ignore into Department values('{deptID}', '{course["Dept"]}');")
    
    # courses
    finalExam = 1 if course["Final_Exam"].strip() == "Yes" else 0
    courseName = course["Course_Name"].replace('"', '""')
    description = course["Course_Description"].replace('"', '""')
    courseInsertion.add(f'insert or ignore into Courses values({course["Course_Code"].split(" ")[1]}, "{courseName}", "{deptID}", {course["Credits"]}, "{description}");')
    
  for row in satisfies:
    deptID = row["Course_Code"].split(" ")[0]
    courseCode = row["Course_Code"].split(" ")[1]
    satisfies = row["Satisfies"].replace('"', '""')
    satisfiesInsertion.add(f'insert or ignore into Satisfies values("{deptID}", {courseCode}, "{satisfies}");')
  
  # text output
  file.write("-- department insertion queries\n")
  for query in departmentInsertion:
    file.write(f"{query}\n")
  
  file.write("\n-- course insertion queries\n")
  for query in courseInsertion:
    file.write(f"{query}\n")
    
  file.write("\n-- satisfies insertion queries\n")
  for query in satisfiesInsertion:
    file.write(f"{query}\n")
  
    
