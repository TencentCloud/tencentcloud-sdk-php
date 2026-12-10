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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>WideTableNodeInfo 宽表数据节点明细，逐节点一行。磁盘为节点配置容量维度，实时用量待存储监控接入</p>
 *
 * @method string getNodeName() 获取<p>节点名（pod 名）</p>
 * @method void setNodeName(string $NodeName) 设置<p>节点名（pod 名）</p>
 * @method string getIp() 获取<p>节点 IP 地址</p>
 * @method void setIp(string $Ip) 设置<p>节点 IP 地址</p>
 * @method string getNodeStatus() 获取<p>节点状态（上游视角），如 running</p>
 * @method void setNodeStatus(string $NodeStatus) 设置<p>节点状态（上游视角），如 running</p>
 * @method integer getDataDisk() 获取<p>数据盘容量(GB)</p>
 * @method void setDataDisk(integer $DataDisk) 设置<p>数据盘容量(GB)</p>
 * @method integer getLogDisk() 获取<p>日志盘容量(GB)</p>
 * @method void setLogDisk(integer $LogDisk) 设置<p>日志盘容量(GB)</p>
 * @method string getNodeId() 获取<p>节点ID（上游 TDSQL-B 节点标识）</p>
 * @method void setNodeId(string $NodeId) 设置<p>节点ID（上游 TDSQL-B 节点标识）</p>
 */
class WideTableNodeInfo extends AbstractModel
{
    /**
     * @var string <p>节点名（pod 名）</p>
     */
    public $NodeName;

    /**
     * @var string <p>节点 IP 地址</p>
     */
    public $Ip;

    /**
     * @var string <p>节点状态（上游视角），如 running</p>
     */
    public $NodeStatus;

    /**
     * @var integer <p>数据盘容量(GB)</p>
     */
    public $DataDisk;

    /**
     * @var integer <p>日志盘容量(GB)</p>
     */
    public $LogDisk;

    /**
     * @var string <p>节点ID（上游 TDSQL-B 节点标识）</p>
     */
    public $NodeId;

    /**
     * @param string $NodeName <p>节点名（pod 名）</p>
     * @param string $Ip <p>节点 IP 地址</p>
     * @param string $NodeStatus <p>节点状态（上游视角），如 running</p>
     * @param integer $DataDisk <p>数据盘容量(GB)</p>
     * @param integer $LogDisk <p>日志盘容量(GB)</p>
     * @param string $NodeId <p>节点ID（上游 TDSQL-B 节点标识）</p>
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
        if (array_key_exists("NodeName",$param) and $param["NodeName"] !== null) {
            $this->NodeName = $param["NodeName"];
        }

        if (array_key_exists("Ip",$param) and $param["Ip"] !== null) {
            $this->Ip = $param["Ip"];
        }

        if (array_key_exists("NodeStatus",$param) and $param["NodeStatus"] !== null) {
            $this->NodeStatus = $param["NodeStatus"];
        }

        if (array_key_exists("DataDisk",$param) and $param["DataDisk"] !== null) {
            $this->DataDisk = $param["DataDisk"];
        }

        if (array_key_exists("LogDisk",$param) and $param["LogDisk"] !== null) {
            $this->LogDisk = $param["LogDisk"];
        }

        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }
    }
}
