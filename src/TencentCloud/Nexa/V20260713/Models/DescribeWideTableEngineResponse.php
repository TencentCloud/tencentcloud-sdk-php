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
 * DescribeWideTableEngine返回参数结构体
 *
 * @method boolean getEnabled() 获取<p>是否已启用并建成宽表引擎。为 false 时其余字段均为空值或 0</p>
 * @method void setEnabled(boolean $Enabled) 设置<p>是否已启用并建成宽表引擎。为 false 时其余字段均为空值或 0</p>
 * @method string getCharset() 获取<p>宽表集群字符集，创建时固定为 utf8mb4</p>
 * @method void setCharset(string $Charset) 设置<p>宽表集群字符集，创建时固定为 utf8mb4</p>
 * @method string getVip() 获取<p>宽表引擎内网连接地址（VIP），未启用时为空</p>
 * @method void setVip(string $Vip) 设置<p>宽表引擎内网连接地址（VIP），未启用时为空</p>
 * @method integer getVPort() 获取<p>宽表引擎连接端口，固定为 4408；未启用时为 0</p>
 * @method void setVPort(integer $VPort) 设置<p>宽表引擎连接端口，固定为 4408；未启用时为 0</p>
 * @method string getStatus() 获取<p>宽表引擎状态。取值：creating-创建中、running-运行中、modifying-变配中、restarting-重启中、modifying_params-改参中、removing-摘除中、removed-已摘除</p>
 * @method void setStatus(string $Status) 设置<p>宽表引擎状态。取值：creating-创建中、running-运行中、modifying-变配中、restarting-重启中、modifying_params-改参中、removing-摘除中、removed-已摘除</p>
 * @method string getStorageType() 获取<p>宽表存储类型。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
 * @method void setStorageType(string $StorageType) 设置<p>宽表存储类型。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
 * @method string getCreateTime() 获取<p>宽表集群创建时间，格式 YYYY-MM-DD HH:mm:ss；未启用时为空</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>宽表集群创建时间，格式 YYYY-MM-DD HH:mm:ss；未启用时为空</p>
 * @method string getKernelVersion() 获取<p>宽表集群内核版本（上游 TDSQL-B 创建的版本），上游不可达时为空</p>
 * @method void setKernelVersion(string $KernelVersion) 设置<p>宽表集群内核版本（上游 TDSQL-B 创建的版本），上游不可达时为空</p>
 * @method integer getCpu() 获取<p>宽表单节点 CPU 核数，上游不可达时为 0</p>
 * @method void setCpu(integer $Cpu) 设置<p>宽表单节点 CPU 核数，上游不可达时为 0</p>
 * @method integer getMemory() 获取<p>宽表单节点内存(GB)，上游不可达时为 0</p>
 * @method void setMemory(integer $Memory) 设置<p>宽表单节点内存(GB)，上游不可达时为 0</p>
 * @method integer getNodeCount() 获取<p>宽表数据节点数量，上游不可达时为 0</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>宽表数据节点数量，上游不可达时为 0</p>
 * @method array getNodeItems() 获取<p>宽表数据节点明细，仅包含数据节点（hybrid），MC 管控节点不展示；上游不可达时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeItems(array $NodeItems) 设置<p>宽表数据节点明细，仅包含数据节点（hybrid），MC 管控节点不展示；上游不可达时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getUpstreamUnreachable() 获取<p>上游 TDSQL-B 是否不可达。为 true 时 KernelVersion、Cpu、Memory、NodeCount、NodeItems 等上游来源字段为零值，本地字段（Status、Vip、VPort、StorageType 等）仍可用</p>
 * @method void setUpstreamUnreachable(boolean $UpstreamUnreachable) 设置<p>上游 TDSQL-B 是否不可达。为 true 时 KernelVersion、Cpu、Memory、NodeCount、NodeItems 等上游来源字段为零值，本地字段（Status、Vip、VPort、StorageType 等）仍可用</p>
 * @method string getInstanceId() 获取<p>宽表集群实例ID（TDSQL-B 侧，tdsql3- 开头），与请求中的 Nexa 实例ID 不同；未启用时为空</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>宽表集群实例ID（TDSQL-B 侧，tdsql3- 开头），与请求中的 Nexa 实例ID 不同；未启用时为空</p>
 * @method string getRegion() 获取<p>宽表集群所在地域，未启用时为空</p>
 * @method void setRegion(string $Region) 设置<p>宽表集群所在地域，未启用时为空</p>
 * @method integer getAppId() 获取<p>宽表集群归属的应用ID，未启用时为 0</p>
 * @method void setAppId(integer $AppId) 设置<p>宽表集群归属的应用ID，未启用时为 0</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeWideTableEngineResponse extends AbstractModel
{
    /**
     * @var boolean <p>是否已启用并建成宽表引擎。为 false 时其余字段均为空值或 0</p>
     */
    public $Enabled;

    /**
     * @var string <p>宽表集群字符集，创建时固定为 utf8mb4</p>
     */
    public $Charset;

    /**
     * @var string <p>宽表引擎内网连接地址（VIP），未启用时为空</p>
     */
    public $Vip;

    /**
     * @var integer <p>宽表引擎连接端口，固定为 4408；未启用时为 0</p>
     */
    public $VPort;

    /**
     * @var string <p>宽表引擎状态。取值：creating-创建中、running-运行中、modifying-变配中、restarting-重启中、modifying_params-改参中、removing-摘除中、removed-已摘除</p>
     */
    public $Status;

    /**
     * @var string <p>宽表存储类型。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
     */
    public $StorageType;

    /**
     * @var string <p>宽表集群创建时间，格式 YYYY-MM-DD HH:mm:ss；未启用时为空</p>
     */
    public $CreateTime;

    /**
     * @var string <p>宽表集群内核版本（上游 TDSQL-B 创建的版本），上游不可达时为空</p>
     */
    public $KernelVersion;

    /**
     * @var integer <p>宽表单节点 CPU 核数，上游不可达时为 0</p>
     */
    public $Cpu;

    /**
     * @var integer <p>宽表单节点内存(GB)，上游不可达时为 0</p>
     */
    public $Memory;

    /**
     * @var integer <p>宽表数据节点数量，上游不可达时为 0</p>
     */
    public $NodeCount;

    /**
     * @var array <p>宽表数据节点明细，仅包含数据节点（hybrid），MC 管控节点不展示；上游不可达时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeItems;

    /**
     * @var boolean <p>上游 TDSQL-B 是否不可达。为 true 时 KernelVersion、Cpu、Memory、NodeCount、NodeItems 等上游来源字段为零值，本地字段（Status、Vip、VPort、StorageType 等）仍可用</p>
     */
    public $UpstreamUnreachable;

    /**
     * @var string <p>宽表集群实例ID（TDSQL-B 侧，tdsql3- 开头），与请求中的 Nexa 实例ID 不同；未启用时为空</p>
     */
    public $InstanceId;

    /**
     * @var string <p>宽表集群所在地域，未启用时为空</p>
     */
    public $Region;

    /**
     * @var integer <p>宽表集群归属的应用ID，未启用时为 0</p>
     */
    public $AppId;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param boolean $Enabled <p>是否已启用并建成宽表引擎。为 false 时其余字段均为空值或 0</p>
     * @param string $Charset <p>宽表集群字符集，创建时固定为 utf8mb4</p>
     * @param string $Vip <p>宽表引擎内网连接地址（VIP），未启用时为空</p>
     * @param integer $VPort <p>宽表引擎连接端口，固定为 4408；未启用时为 0</p>
     * @param string $Status <p>宽表引擎状态。取值：creating-创建中、running-运行中、modifying-变配中、restarting-重启中、modifying_params-改参中、removing-摘除中、removed-已摘除</p>
     * @param string $StorageType <p>宽表存储类型。取值：CLOUD_SSD-云盘、LOCAL_SSD-本地SSD盘</p>
     * @param string $CreateTime <p>宽表集群创建时间，格式 YYYY-MM-DD HH:mm:ss；未启用时为空</p>
     * @param string $KernelVersion <p>宽表集群内核版本（上游 TDSQL-B 创建的版本），上游不可达时为空</p>
     * @param integer $Cpu <p>宽表单节点 CPU 核数，上游不可达时为 0</p>
     * @param integer $Memory <p>宽表单节点内存(GB)，上游不可达时为 0</p>
     * @param integer $NodeCount <p>宽表数据节点数量，上游不可达时为 0</p>
     * @param array $NodeItems <p>宽表数据节点明细，仅包含数据节点（hybrid），MC 管控节点不展示；上游不可达时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $UpstreamUnreachable <p>上游 TDSQL-B 是否不可达。为 true 时 KernelVersion、Cpu、Memory、NodeCount、NodeItems 等上游来源字段为零值，本地字段（Status、Vip、VPort、StorageType 等）仍可用</p>
     * @param string $InstanceId <p>宽表集群实例ID（TDSQL-B 侧，tdsql3- 开头），与请求中的 Nexa 实例ID 不同；未启用时为空</p>
     * @param string $Region <p>宽表集群所在地域，未启用时为空</p>
     * @param integer $AppId <p>宽表集群归属的应用ID，未启用时为 0</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Enabled",$param) and $param["Enabled"] !== null) {
            $this->Enabled = $param["Enabled"];
        }

        if (array_key_exists("Charset",$param) and $param["Charset"] !== null) {
            $this->Charset = $param["Charset"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("VPort",$param) and $param["VPort"] !== null) {
            $this->VPort = $param["VPort"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("KernelVersion",$param) and $param["KernelVersion"] !== null) {
            $this->KernelVersion = $param["KernelVersion"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("NodeItems",$param) and $param["NodeItems"] !== null) {
            $this->NodeItems = [];
            foreach ($param["NodeItems"] as $key => $value){
                $obj = new WideTableNodeInfo();
                $obj->deserialize($value);
                array_push($this->NodeItems, $obj);
            }
        }

        if (array_key_exists("UpstreamUnreachable",$param) and $param["UpstreamUnreachable"] !== null) {
            $this->UpstreamUnreachable = $param["UpstreamUnreachable"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
