<?php
/**
 * Newsletter Controller
 */

class NewsletterController
{
    /**
     * Subscribe to newsletter
     */
    public function subscribe(): void
    {
        header('Content-Type: application/json');

        $email = trim($_POST['email'] ?? '');
        $privacy = isset($_POST['privacy']);

        // Validation
        if (empty($email)) {
            echo json_encode(['success' => false, 'error' => 'E-Mail ist erforderlich']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'error' => 'Ungültige E-Mail-Adresse']);
            return;
        }

        if (!$privacy) {
            echo json_encode(['success' => false, 'error' => 'Bitte stimmen Sie der Datenschutzerklärung zu']);
            return;
        }

        // Rate limiting
        if (isActionRateLimited('newsletter', 3, 60, $email)) {
            echo json_encode(['success' => false, 'error' => 'Zu viele Anfragen. Bitte versuchen Sie es später erneut.']);
            return;
        }

        try {
            $db = getDbConnection();

            // Check if already subscribed
            $stmt = $db->prepare("SELECT id, is_active FROM newsletter_subscribers WHERE email = ?");
            $stmt->execute([$email]);
            $existing = $stmt->fetch();

            if ($existing) {
                if ($existing['is_active']) {
                    echo json_encode(['success' => false, 'error' => 'Diese E-Mail ist bereits für den Newsletter angemeldet']);
                } else {
                    // Reactivate subscription
                    $stmt = $db->prepare("UPDATE newsletter_subscribers SET is_active = TRUE, unsubscribed_at = NULL WHERE id = ?");
                    $stmt->execute([$existing['id']]);
                    logRateLimitedAction('newsletter', $email, true);
                    echo json_encode(['success' => true, 'message' => 'Willkommen zurück! Ihre Anmeldung wurde reaktiviert.']);
                }
                return;
            }

            // Insert new subscriber
            $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
            $stmt->execute([$email]);

            logRateLimitedAction('newsletter', $email, true);

            echo json_encode(['success' => true, 'message' => 'Vielen Dank! Sie wurden erfolgreich für den Newsletter angemeldet.']);

        } catch (PDOException $e) {
            logRateLimitedAction('newsletter', $email, false);
            echo json_encode(['success' => false, 'error' => 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später erneut.']);
        }
    }

    /**
     * Unsubscribe from newsletter
     */
    public function unsubscribe(): void
    {
        $email = trim($_GET['email'] ?? '');
        $token = trim($_GET['token'] ?? '');

        // Simple token validation (in production, use proper signed tokens)
        $expectedToken = substr(hash('sha256', $email . 'newsletter_secret'), 0, 16);

        if (empty($email) || $token !== $expectedToken) {
            view('newsletter/unsubscribe', ['success' => false, 'error' => 'Ungültiger Abmeldelink']);
            return;
        }

        try {
            $db = getDbConnection();
            $stmt = $db->prepare("UPDATE newsletter_subscribers SET is_active = FALSE, unsubscribed_at = NOW() WHERE email = ? AND is_active = TRUE");
            $stmt->execute([$email]);

            if ($stmt->rowCount() > 0) {
                view('newsletter/unsubscribe', ['success' => true, 'message' => 'Sie wurden erfolgreich vom Newsletter abgemeldet.']);
            } else {
                view('newsletter/unsubscribe', ['success' => false, 'error' => 'Diese E-Mail ist nicht für den Newsletter angemeldet.']);
            }
        } catch (PDOException $e) {
            view('newsletter/unsubscribe', ['success' => false, 'error' => 'Ein Fehler ist aufgetreten.']);
        }
    }
}
