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
 * SQL Server 单个会话详情，字段与前端会话列表页面保持精简 8 列结构，来源于 sys.dm_exec_sessions + sys.dm_exec_requests + sys.dm_exec_sql_text。
 *
 * @method string getID() 获取<p>会话ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setID(string $ID) 设置<p>会话ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUser() 获取<p>登录用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUser(string $User) 设置<p>登录用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getHost() 获取<p>客户端主机名或 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHost(string $Host) 设置<p>客户端主机名或 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDB() 获取<p>所在数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDB(string $DB) 设置<p>所在数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCommand() 获取<p>命令类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCommand(string $Command) 设置<p>命令类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getState() 获取<p>会话状态，如 running / sleeping / suspended。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setState(string $State) 设置<p>会话状态，如 running / sleeping / suspended。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTimeSec() 获取<p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeSec(string $TimeSec) 设置<p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInfo() 获取<p>当前执行的 SQL 文本。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInfo(string $Info) 设置<p>当前执行的 SQL 文本。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SqlServerProcessItem extends AbstractModel
{
    /**
     * @var string <p>会话ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ID;

    /**
     * @var string <p>登录用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $User;

    /**
     * @var string <p>客户端主机名或 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Host;

    /**
     * @var string <p>所在数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DB;

    /**
     * @var string <p>命令类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Command;

    /**
     * @var string <p>会话状态，如 running / sleeping / suspended。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $State;

    /**
     * @var string <p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeSec;

    /**
     * @var string <p>当前执行的 SQL 文本。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Info;

    /**
     * @param string $ID <p>会话ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $User <p>登录用户名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Host <p>客户端主机名或 IP。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DB <p>所在数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Command <p>命令类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $State <p>会话状态，如 running / sleeping / suspended。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TimeSec <p>运行时间，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Info <p>当前执行的 SQL 文本。</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("DB",$param) and $param["DB"] !== null) {
            $this->DB = $param["DB"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("TimeSec",$param) and $param["TimeSec"] !== null) {
            $this->TimeSec = $param["TimeSec"];
        }

        if (array_key_exists("Info",$param) and $param["Info"] !== null) {
            $this->Info = $param["Info"];
        }
    }
}
