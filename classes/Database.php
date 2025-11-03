<?php
/**
 * ============================================
 * CLASSE DATABASE - YAMO
 * ============================================
 * 
 * Cette classe implémente le pattern Singleton pour gérer
 * les connexions à la base de données PostgreSQL.
 * Elle centralise la gestion des connexions PDO et assure
 * qu'une seule instance de connexion soit maintenue.
 * 
 * FONCTIONNALITÉS:
 * - Connexion unique à la base (Singleton)
 * - Configuration via constantes DB_*
 * - Gestion d'erreurs PDO
 * - Prévention des injections SQL
 * 
 * USAGE:
 * $db = Database::getInstance()->getConnection();
 * 
 * @author MiniMax Agent
 * @version 1.0.0
 * @date 2025-11-03
 * @package YAMO
 */

/**
 * ============================================
 * DÉFINITION DE LA CLASSE DATABASE
 * ============================================
 * 
 * Pattern Singleton: Une seule instance de la classe
 * est créée et partagée dans toute l'application.
 */
class Database
{
    /**
     * ============================================
     * PROPRIÉTÉS STATIQUES
     * ============================================
     */
    
    /**
     * Instance unique de la classe Database (Singleton)
     * @var Database|null
     */
    private static $instance = null;

    /**
     * Objet de connexion PDO pour PostgreSQL
     * @var PDO
     */
    private $connection;

    /**
     * ============================================
     * CONSTRUCTEUR PRIVÉ (SINGLETON)
     * ============================================
     * 
     * Initialise la connexion PDO à PostgreSQL avec gestion d'erreurs.
     * Les paramètres de connexion proviennent des constantes DB_*.
     * En cas d'erreur, un message détaillé est affiché en mode debug.
     */
    private function __construct()
    {
        try {
            // Construire la chaîne de connexion PDO
            $dsn = sprintf(
                "pgsql:host=%s;port=%s;dbname=%s;connect_timeout=30",
                DB_HOST,
                DB_PORT,
                DB_NAME
            );

            // Options PDO pour la sécurité et les performances
            $pdoOptions = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 30
            ];

            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $pdoOptions);

            // Définir le schéma de recherche par défaut
            $this->connection->exec("SET search_path TO public");

        } catch (PDOException $e) {
            // Logger l'erreur et rediriger vers une page d'erreur
            $errorMessage = "Erreur de connexion à la base de données : " . $e->getMessage();
            error_log($errorMessage);
            
            handleError($errorMessage, 503);
        }
    }

    /**
     * Gets the single instance of the Database class.
     *
     * @return Database The singleton instance.
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Gets the raw PDO connection object.
     *
     * @return PDO The PDO connection object.
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Prepares and executes a SQL query.
     *
     * @param string $sql The SQL query to execute.
     * @param array  $params The parameters to bind to the query.
     * @return PDOStatement The prepared statement object.
     * @throws Exception if the query fails in debug mode.
     */
    public function query($sql, $params = [])
    {
        try {
            // Validate SQL is not empty
            if (empty(trim($sql))) {
                throw new Exception("La requête SQL ne peut pas être vide");
            }
            
            // Ensure params is an array
            if (!is_array($params)) {
                throw new Exception("Les paramètres doivent être un tableau");
            }
            
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            $errorMsg = "Erreur de base de données";
            
            if (APP_DEBUG) {
                $errorMsg = "Erreur SQL : " . $e->getMessage() . " | Query: " . $sql;
                error_log($errorMsg);
            }
            
            throw new Exception($errorMsg);
        }
    }

    /**
     * Fetches all rows from a query result.
     *
     * @param string $sql The SQL query.
     * @param array  $params The parameters to bind.
     * @return array An array of all result rows.
     */
    public function fetchAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetches a single row from a query result.
     *
     * @param string $sql The SQL query.
     * @param array  $params The parameters to bind.
     * @return mixed The result row, or false if no row is found.
     */
    public function fetchOne($sql, $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }

    /**
     * Executes a statement and returns the number of affected rows.
     *
     * @param string $sql The SQL statement.
     * @param array  $params The parameters to bind.
     * @return int The number of affected rows.
     */
    public function execute($sql, $params = [])
    {
        return $this->query($sql, $params)->rowCount();
    }

    /**
     * Gets the ID of the last inserted row.
     *
     * @param string|null $sequence The name of the sequence object.
     * @return string The ID of the last inserted row.
     */
    public function lastInsertId($sequence = null)
    {
        return $this->connection->lastInsertId($sequence);
    }

    /**
     * Begins a database transaction.
     *
     * @return bool True on success, false on failure.
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    /**
     * Commits a database transaction.
     *
     * @return bool True on success, false on failure.
     */
    public function commit()
    {
        return $this->connection->commit();
    }

    /**
     * Rolls back a database transaction.
     *
     * @return bool True on success, false on failure.
     */
    public function rollback()
    {
        return $this->connection->rollback();
    }

    /**
     * Checks if the database connection is alive.
     *
     * @return bool True if connected, false otherwise.
     */
    public function isConnected()
    {
        try {
            $this->connection->query('SELECT 1');
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Checks if currently in a transaction.
     *
     * @return bool True if in transaction, false otherwise.
     */
    public function inTransaction()
    {
        return $this->connection->inTransaction();
    }
}
