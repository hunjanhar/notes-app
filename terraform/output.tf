output "SERVER_IP" {
    value = aws_instance.ubuntu.public_ip
    description = "Public IP address of the Ubuntu instance"
}

output "DB_NAME" {
  description = "The name of the database created inside MySQL"
  value       = aws_db_instance.notes-app-mysql.db_name
}

output "DB_HOST" {
  description = "The connection endpoint/host for your RDS instance"
  value       = aws_db_instance.notes-app-mysql.address
}

output "DB_USER" {
  description = "The master username for database login"
  value       = aws_db_instance.notes-app-mysql.username
}

output "DB_PASSWORD" {
  description = "The dynamically generated master password"
  value       = random_password.db_password.result
  sensitive   = true
}
