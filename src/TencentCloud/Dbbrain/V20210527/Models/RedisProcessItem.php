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
 * Redis 单个会话详情。ProxyId 与 NodeId 二选一：proxy 模式下返回 ProxyId，直连模式下返回 NodeId。
 *
 * @method integer getId() 获取<p>会话 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setId(integer $Id) 设置<p>会话 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAddress() 获取<p>访问来源，IP 地址和端口号。格式：IP:Port。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAddress(string $Address) 设置<p>访问来源，IP 地址和端口号。格式：IP:Port。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getFileDescriptor() 获取<p>文件描述符。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFileDescriptor(integer $FileDescriptor) 设置<p>文件描述符。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>会话名称，使用 CLIENT SETNAME 命令设置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>会话名称，使用 CLIENT SETNAME 命令设置。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLastCommand() 获取<p>最后一次执行的命令。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLastCommand(string $LastCommand) 设置<p>最后一次执行的命令。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAge() 获取<p>会话存活时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAge(integer $Age) 设置<p>会话存活时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIdle() 获取<p>最后一次执行命令后空闲的时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIdle(integer $Idle) 设置<p>最后一次执行命令后空闲的时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProxyId() 获取<p>会话所属的 Proxy 节点 ID（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProxyId(string $ProxyId) 设置<p>会话所属的 Proxy 节点 ID（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNodeId() 获取<p>会话所属的 Node 节点 ID（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeId(string $NodeId) 设置<p>会话所属的 Node 节点 ID（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class RedisProcessItem extends AbstractModel
{
    /**
     * @var integer <p>会话 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Id;

    /**
     * @var string <p>访问来源，IP 地址和端口号。格式：IP:Port。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Address;

    /**
     * @var integer <p>文件描述符。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FileDescriptor;

    /**
     * @var string <p>会话名称，使用 CLIENT SETNAME 命令设置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>最后一次执行的命令。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LastCommand;

    /**
     * @var integer <p>会话存活时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Age;

    /**
     * @var integer <p>最后一次执行命令后空闲的时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Idle;

    /**
     * @var string <p>会话所属的 Proxy 节点 ID（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProxyId;

    /**
     * @var string <p>会话所属的 Node 节点 ID（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeId;

    /**
     * @param integer $Id <p>会话 ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Address <p>访问来源，IP 地址和端口号。格式：IP:Port。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $FileDescriptor <p>文件描述符。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>会话名称，使用 CLIENT SETNAME 命令设置。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LastCommand <p>最后一次执行的命令。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Age <p>会话存活时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Idle <p>最后一次执行命令后空闲的时间，单位：秒。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProxyId <p>会话所属的 Proxy 节点 ID（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NodeId <p>会话所属的 Node 节点 ID（仅在直连模式下返回）。</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Address",$param) and $param["Address"] !== null) {
            $this->Address = $param["Address"];
        }

        if (array_key_exists("FileDescriptor",$param) and $param["FileDescriptor"] !== null) {
            $this->FileDescriptor = $param["FileDescriptor"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("LastCommand",$param) and $param["LastCommand"] !== null) {
            $this->LastCommand = $param["LastCommand"];
        }

        if (array_key_exists("Age",$param) and $param["Age"] !== null) {
            $this->Age = $param["Age"];
        }

        if (array_key_exists("Idle",$param) and $param["Idle"] !== null) {
            $this->Idle = $param["Idle"];
        }

        if (array_key_exists("ProxyId",$param) and $param["ProxyId"] !== null) {
            $this->ProxyId = $param["ProxyId"];
        }

        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }
    }
}
