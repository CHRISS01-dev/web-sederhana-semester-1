# Panduan RBAC (Role-Based Access Control)

Dokumentasi hak akses Kubernetes untuk namespace **web-orang-ganteng** (`k8s/06-rbac-roles.yaml`).

## Daftar Role

| Role | Resource | Hak Akses |
| :--- | :--- | :--- |
| developer | pods, services, deployments, configmaps | get, list, watch, create, update, patch |
| developer | pods/log | get, list |
| viewer | pods, services, deployments | get, list, watch |

## RoleBinding

- **developer-binding**: Memberikan role `developer` ke user `christiano`.
- **viewer-binding**: Memberikan role `viewer` ke user `guest`.

## Perintah Penting

1. Terapkan RBAC:
   kubectl apply -f k8s/06-rbac-roles.yaml

2. Cek Role dan RoleBinding:
   kubectl get roles,rolebindings -n web-orang-ganteng

3. Cek izin user:
   kubectl auth can-i create deployments -n web-orang-ganteng --as=christiano
   kubectl auth can-i get pods -n web-orang-ganteng --as=guest