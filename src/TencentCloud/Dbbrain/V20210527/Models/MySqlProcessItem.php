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
 * MySQL 系列产品单个会话项。
 *
 * @method string getID() 获取<p>线程ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setID(string $ID) 设置<p>线程ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUser() 获取<p>线程的操作账号名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUser(string $User) 设置<p>线程的操作账号名。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getHost() 获取<p>线程的操作主机地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHost(string $Host) 设置<p>线程的操作主机地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDB() 获取<p>线程的操作数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDB(string $DB) 设置<p>线程的操作数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getState() 获取<p>线程的操作状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setState(string $State) 设置<p>线程的操作状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCommand() 获取<p>线程的执行类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCommand(string $Command) 设置<p>线程的执行类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTime() 获取<p>线程的操作时长，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTime(string $Time) 设置<p>线程的操作时长，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInfo() 获取<p>线程的操作语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInfo(string $Info) 设置<p>线程的操作语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSqlType() 获取<p>SQL 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlType(string $SqlType) 设置<p>SQL 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNodeId() 获取<p>节点ID（仅 TDStore 产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeId(string $NodeId) 设置<p>节点ID（仅 TDStore 产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MySqlProcessItem extends AbstractModel
{
    /**
     * @var string <p>线程ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ID;

    /**
     * @var string <p>线程的操作账号名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $User;

    /**
     * @var string <p>线程的操作主机地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Host;

    /**
     * @var string <p>线程的操作数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DB;

    /**
     * @var string <p>线程的操作状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $State;

    /**
     * @var string <p>线程的执行类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Command;

    /**
     * @var string <p>线程的操作时长，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Time;

    /**
     * @var string <p>线程的操作语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Info;

    /**
     * @var string <p>SQL 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlType;

    /**
     * @var string <p>节点ID（仅 TDStore 产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeId;

    /**
     * @param string $ID <p>线程ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $User <p>线程的操作账号名。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Host <p>线程的操作主机地址。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DB <p>线程的操作数据库。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $State <p>线程的操作状态。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Command <p>线程的执行类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Time <p>线程的操作时长，单位秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Info <p>线程的操作语句。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SqlType <p>SQL 类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NodeId <p>节点ID（仅 TDStore 产品返回）。</p>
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

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("Command",$param) and $param["Command"] !== null) {
            $this->Command = $param["Command"];
        }

        if (array_key_exists("Time",$param) and $param["Time"] !== null) {
            $this->Time = $param["Time"];
        }

        if (array_key_exists("Info",$param) and $param["Info"] !== null) {
            $this->Info = $param["Info"];
        }

        if (array_key_exists("SqlType",$param) and $param["SqlType"] !== null) {
            $this->SqlType = $param["SqlType"];
        }

        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }
    }
}
