<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PostgreSQL 单个会话详情，列名全大写（对齐 v1 handler upperNames）。
 *
 * @method string getPID() 获取<p>进程ID（后端进程 pid）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPID(string $PID) 设置<p>进程ID（后端进程 pid）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getHost() 获取<p>客户端 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHost(string $Host) 设置<p>客户端 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getClientPort() 获取<p>客户端端口。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setClientPort(string $ClientPort) 设置<p>客户端端口。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDB() 获取<p>数据库名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDB(string $DB) 设置<p>数据库名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUser() 获取<p>用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUser(string $User) 设置<p>用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInfo() 获取<p>SQL 语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInfo(string $Info) 设置<p>SQL 语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAppName() 获取<p>应用名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAppName(string $AppName) 设置<p>应用名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatementStart() 获取<p>语句开始时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatementStart(string $StatementStart) 设置<p>语句开始时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getState() 获取<p>会话状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setState(string $State) 设置<p>会话状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSqlId() 获取<p>SQL ID（模板 ID）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlId(string $SqlId) 设置<p>SQL ID（模板 ID）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTimeSec() 获取<p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeSec(string $TimeSec) 设置<p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class PostgresProcessItem extends AbstractModel
{
    /**
     * @var string <p>进程ID（后端进程 pid）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PID;

    /**
     * @var string <p>客户端 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Host;

    /**
     * @var string <p>客户端端口。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ClientPort;

    /**
     * @var string <p>数据库名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DB;

    /**
     * @var string <p>用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $User;

    /**
     * @var string <p>SQL 语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Info;

    /**
     * @var string <p>应用名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AppName;

    /**
     * @var string <p>语句开始时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StatementStart;

    /**
     * @var string <p>会话状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $State;

    /**
     * @var string <p>SQL ID（模板 ID）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlId;

    /**
     * @var string <p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeSec;

    /**
     * @param string $PID <p>进程ID（后端进程 pid）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Host <p>客户端 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ClientPort <p>客户端端口。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DB <p>数据库名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $User <p>用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Info <p>SQL 语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AppName <p>应用名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StatementStart <p>语句开始时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $State <p>会话状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SqlId <p>SQL ID（模板 ID）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TimeSec <p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("PID",$param) and $param["PID"] !== null) {
            $this->PID = $param["PID"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("ClientPort",$param) and $param["ClientPort"] !== null) {
            $this->ClientPort = $param["ClientPort"];
        }

        if (array_key_exists("DB",$param) and $param["DB"] !== null) {
            $this->DB = $param["DB"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Info",$param) and $param["Info"] !== null) {
            $this->Info = $param["Info"];
        }

        if (array_key_exists("AppName",$param) and $param["AppName"] !== null) {
            $this->AppName = $param["AppName"];
        }

        if (array_key_exists("StatementStart",$param) and $param["StatementStart"] !== null) {
            $this->StatementStart = $param["StatementStart"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("SqlId",$param) and $param["SqlId"] !== null) {
            $this->SqlId = $param["SqlId"];
        }

        if (array_key_exists("TimeSec",$param) and $param["TimeSec"] !== null) {
            $this->TimeSec = $param["TimeSec"];
        }
    }
}
