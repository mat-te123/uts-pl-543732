# ── STAGE 1: Build Static Assets ──────────────────────────────────────────
FROM node:24-alpine@sha256:deb5d6677935319519001805859a80efb24b45a7e9e291f574809f3b938eba6f AS build-stage

WORKDIR /app

# Copy package manifests first to leverage Docker layer caching
COPY package*.json ./

# Use npm ci for clean, reliable production dependency installation
RUN npm ci

# Copy source code and build the production bundle
COPY . .

ARG VITE_API_URL
ENV VITE_API_URL=$VITE_API_URL

RUN npm run build

# ── STAGE 2: Production Server (Nginx) ────────────────────────────────────
FROM nginxinc/nginx-unprivileged:1.29-alpine@sha256:0c79d56aee561a1d81c63f00eee5fb5fe29279560cdc55e91425133104c7fbe6 AS production-stage

# Copy built static files from Stage 1
COPY --from=build-stage /app/dist /usr/share/nginx/html

# Copy custom Nginx configuration to prevent Vue Router 404 errors on refresh
COPY nginx.conf /etc/nginx/conf.d/default.conf

USER nginx

EXPOSE 8080

CMD ["nginx", "-g", "daemon off;"]