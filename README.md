# Business-Sales-Assistant-n8n

An AI assistant that answers customer questions, qualifies potential clients and books
meetings automatically. This is a practice project with a simulated client, built during
Workana's The Accelerator program.

## Problem
A sales team spends time answering the same questions and qualifying contacts by hand,
while customers wait for a reply.

## What it does
- Answers frequent questions using a knowledge base (RAG).
- Qualifies each lead: project size, urgency and company.
- Hands the conversation to a person when the case requires it.
- Books meetings in Google Calendar through its API.
- Stores leads and conversation history in MySQL.

## Tech stack
n8n · Google Gemini · RAG (Simple Vector Store) · MySQL · PHP · Google Calendar API · HTML

## How it works
1. The user writes in the test chat.
2. The n8n agent queries the knowledge base and replies in a structured format.
3. When the conversation includes meeting details, a PHP script creates the event in Google Calendar.
4. Lead data and conversation history are saved in MySQL.

## Tested cases
1. Informational question
2. Lead qualification
3. Meeting scheduling

(See the `screenshots/` folder.)

## How to run it
1. Import `workflow/workflow-final.json` into n8n.
2. Create the database with `database/tablas.sql`.
3. Set up your own credentials (Gemini, MySQL, Google Calendar).
4. In `scheduling/agendar.php`, replace the calendar ID placeholder and point it to your own service account key.
5. Load the knowledge base and test with `web-test/chat.html`.

## Scope and limitations
- Tested in the n8n chat, not with real customers.
- Messaging-channel delivery is disabled; connecting a real production channel would be a second phase.
- No credentials are included in this repository.

## Author
Stephanie · Electronic Engineer · AI chatbots, automation and data
