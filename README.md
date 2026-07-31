# 📝 NotesApp

A full-stack PHP Notes CRUD application deployed on AWS with Kubernetes (K3s), Terraform-managed infrastructure, Ansible-provisioned servers, and a complete CI/CD pipeline using GitHub Actions.

![AWS Architecture](assets/architetcure.png)

---

## Overview

NotesApp is a multi-user notes management application that allows users to register, log in, and perform CRUD operations on their personal notes. It is backed by a MySQL database and runs inside a Kubernetes cluster on a single EC2 instance provisioned entirely with Terraform and configured with Ansible.

![Application Layout](assets/app1.png)
![Application Layout](assets/app2.png)
![Application Layout](assets/app3.png)

**Application features:**
- User registration and login
- Create, read, update, delete notes
- Session-based authentication
- Bootstrap-styled UI

---

## Project Structure

```
notes-app/
├── .github/
│   └── workflows/              # Github Action Workflow
├── terraform/                  # AWS infrastructure
│   └── playbooks/
│       ├── config.yml          # Ansible top-level playbook
│       └── roles/config/       # Install K3s, Helm, kube-prometheus-stack
├── remote-infa/                # Terraform remote state backend
├── k8s/
│   └── prod/                   # Production K8s manifests
├── controller/                # PHP controllers (login, logout, CRUD)
├── components/                # Shared header/footer PHP partials
├── database/
│   └── database.php           # PDO MySQL connection
├── index.php                  # Landing page
├── login.php                  # Login form
├── sigin.php                  # Registration form
├── notes.php                  # Notes CRUD page
├── NotesApp.sql               # DB schema + seed
├── Dockerfile                 # php:8.2-alpine image
├── docker-compose.yml         # Local Docker compose (web + db)
└── .trivyignore               # Trivy suppression rules
```

---

## CI/CD Pipeline

Triggered on every push to `main`. Stages run sequentially:

```
push to main
     │
     ▼
┌──────────┐     ┌─────────────────┐     ┌────────────────────┐
│   test   │────►│  security-scan  │────►│       build        │
│ PHP lint │     │ Trivy FS        │     │ Docker build+scan  │
│ php -l   │     │ Gitleaks        │     │ Push to Docker Hub │
└──────────┘     │ Semgrep SAST    │     │ Tag: v-{SHA8}      │
                 └─────────────────┘     └────────────────────┘
                                                  │
                                                  ▼
                                         ┌────────────────────┐
                                         │       deploy       │
                                         │ SSH → EC2          │
                                         │ kubectl apply -k   │
                                         │ DB secrets inject  │
                                         │ Port-forward svcs  │
                                         └────────────────────┘
                                                  │
                                                  ▼
                                         ┌────────────────────┐
                                         │    owzap-zip       │
                                         │ OWASP ZAP scan     │
                                         │ :8000 baseline     │
                                         └────────────────────┘
                                                  │
                                                  ▼
                                         ┌────────────────────┐
                                         │      notify        │
                                         │ Email (Gmail SMTP) │
                                         │ HTML status report │
                                         └────────────────────┘
```

### Required GitHub Secrets & Variables

| Type | Key | Description |
|---|---|---|
| Secret | `DOCKERHUB_USERNAME` | Docker Hub username |
| Secret | `DOCKERHUB_TOKEN` | Docker Hub access token |
| Secret | `private_key` | SSH private key for EC2 |
| Secret | `DB_HOST` | RDS endpoint (`terraform output DB_HOST`) |
| Secret | `DB_USER` | DB username (`admin`) |
| Secret | `DB_NAME` | DB name (`notes_db`) |
| Secret | `DB_PASSWORD` | Generated DB password |
| Secret | `MAIL_USERNAME` | Gmail address for notifications |
| Secret | `MAIL_APP_PASSWORD` | Gmail App Password |
| Secret | `EMAIL` | Recipient email for notifications |
| Secret | `TOKEN` | GitHub token (for Gitleaks) |
| Variable | `SERVER_IP` | EC2 public IP |

## License

MIT — see [LICENCE](LICENCE) for details.
