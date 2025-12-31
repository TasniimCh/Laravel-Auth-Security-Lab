# Authentication Security Lab

## Project Purpose

This is an authentication security lab focused on understanding system design and security trade-offs. The project explores different authentication models and their implications through a controlled, experimental approach.

## What This Branch Represents

This branch establishes the **base application context** for the authentication security lab. It defines:

- What a user is (using Laravel's default User model)
- What pages exist (login and welcome pages)
- What "login / logout lifecycle" means at a conceptual level

## How the Project Will Evolve

Authentication models will be implemented in **separate Git branches**. Each branch will:

- Use the same application structure
- Implement the same routes (`/`, `/login`, `/logout`)
- Use different trust models and authentication mechanisms
- Allow for comparison of security trade-offs, complexity, and implementation approaches

This branching strategy enables a controlled comparison of different authentication approaches while maintaining a consistent baseline.
