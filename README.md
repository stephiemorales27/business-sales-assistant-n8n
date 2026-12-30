# AI Sales Assistant for Businesses
# AI Sales Assistant for Businesses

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

## Project structure
workflow/workflow-final.json                 n8n workflow
knowledge-base/base-conocimiento-final.md    10 knowledge-base chunks and public sources
database/tablas.sql                          MySQL tables (leads and conversation history)
scheduling/agendar.php                       Creates the Google Calendar event
web-test/chat.html                           Test page with the n8n chat widget

Some identifiers (node names, table columns, field names such as `tamano_proyecto`) are
kept in Spanish because the workflow references them.

## How to run it
1. Import `workflow/workflow-final.json` into n8n.
2. Create the database by running `database/tablas.sql` (it creates `asistente_workana`; select this
   database in your n8n MySQL credentials).
3. Set up your own credentials in n8n (Gemini, MySQL, Google Calendar).
4. Copy `scheduling/agendar.php` to your local web server root (e.g. XAMPP `htdocs`), so the
   workflow can call `http://127.0.0.1/agendar.php`. For safety, the script only accepts requests
   from localhost, so n8n and the web server must run on the same computer. Replace the calendar ID
   placeholder, share that calendar with your service account, and place your own service account
   key outside the project folder (the script looks for `../private/calendar-key.json`).
5. Run the "Chunks" branch manually to load the knowledge base, then test with `web-test/chat.html`
   (replace `YOUR-WEBHOOK-ID` with your chat trigger's URL; activate the workflow first).

## Scope and limitations
- Tested in the n8n chat, not with real customers.
- Messaging-channel delivery is disabled; connecting a real production channel would be a second phase.
- The documented test cases were run with the original Spanish version. This English version
  translates the agent instructions and knowledge base.
- No credentials are included in this repository.

## Author
Stephanie · Electronic Engineering · AI chatbots, automation and data
