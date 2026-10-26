# syntax=docker/dockerfile:1
ARG GO_VERSION=1.27
ARG AIR_VERSION=v1.63.0

FROM golang:${GO_VERSION}-trixie AS base
ENV GOTOOLCHAIN=local \
    CGO_ENABLED=0
WORKDIR /src
RUN groupadd --system --gid 10001 app \
    && useradd --system --uid 10001 --gid app --create-home --shell /usr/sbin/nologin app

FROM base AS dev
ARG AIR_VERSION
RUN --mount=type=cache,target=/root/.cache/go-build \
    --mount=type=cache,target=/go/pkg/mod \
    GOBIN=/usr/local/bin go install "github.com/air-verse/air@${AIR_VERSION}"
COPY go.mod go.sum ./
RUN --mount=type=cache,target=/go/pkg/mod \
    go mod download
USER 10001:10001
EXPOSE 8080
CMD ["air", "-c", ".air.toml"]

FROM base AS build
ARG APP_VERSION=dev
ARG APP_REVISION=unknown
COPY go.mod go.sum ./
RUN --mount=type=cache,target=/go/pkg/mod \
    go mod download
COPY . .
RUN --mount=type=cache,target=/root/.cache/go-build \
    --mount=type=cache,target=/go/pkg/mod \
    go build -trimpath \
    -ldflags "-s -w -X main.version=${APP_VERSION} -X main.revision=${APP_REVISION}" \
    -o /out/server ./cmd/server

FROM build AS test
CMD ["sh", "-c", "go vet ./... && CGO_ENABLED=1 go test -race -count=1 ./..."]

FROM gcr.io/distroless/static-debian13:nonroot AS prod
ENV APP_PORT=8080
COPY --from=build /out/server /app/server
USER 65532:65532
EXPOSE 8080
ENTRYPOINT ["/app/server"]
