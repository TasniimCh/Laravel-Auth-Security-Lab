# Session-Based Authentication

## Overview

This is an authentication security lab focused on understanding system design and security trade-offs. The project explores different authentication models and their implications through a controlled, experimental approach.

## What This Branch Represents

This branch implements session-based authentication using Laravel’s web guard with sessions stored in the database.

It builds directly on top of the baseline application and introduces the first concrete authentication model used as a reference for all future comparisons.

In this branch, we focus on:

- Server-side session management

- Cookie-based session identification

- Login → authenticated state → logout lifecycle

- Observing session creation and invalidation in the database
