# MurTest_AutoOrderCancel

Automatically cancels orders via cron based on configurable rules.

## Purpose

Runs a scheduled cron job that finds orders matching selected statuses and cancels them if they are older than a configured number of hours (and created after a set start date). Up to 200 orders are processed per run.

## Configuration

`Stores > Configuration > MurTest > Auto Order Cancel`

| Setting | Description |
|---|---|
| Enabled | Enable/disable the module |
| Order Statuses to Cancel | Which order statuses trigger cancellation |
| Hours to wait before cancellation | Minimum age of the order before it gets cancelled |
| Start date | Only orders created on or after this date are affected (format: Y-m-d) |
| Cron Schedule | Cron expression controlling how often the job runs |

A comment is added to each cancelled order's status history for traceability.
