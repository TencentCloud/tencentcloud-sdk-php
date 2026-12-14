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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 主机基础信息，包括机器类型、IP、标签、主机唯一标识和地域
 *
 * @method string getMachineType() 获取<p>机器所属专区类型</p><p>枚举值：</p><ul><li>CVM：云服务器</li><li>BM：黑石</li><li>ECM：边缘计算</li><li>LH：轻量应用服务器</li><li>EKS-NATIVE：TKE原生节点</li><li>Other：混合云专区</li></ul>
 * @method void setMachineType(string $MachineType) 设置<p>机器所属专区类型</p><p>枚举值：</p><ul><li>CVM：云服务器</li><li>BM：黑石</li><li>ECM：边缘计算</li><li>LH：轻量应用服务器</li><li>EKS-NATIVE：TKE原生节点</li><li>Other：混合云专区</li></ul>
 * @method string getAgentStatus() 获取<p>主机 agent 状态</p><p>枚举值：</p><ul><li>在线： ONLINE</li><li>离线： OFFLINE</li><li>未安装： UNINSTALL</li></ul>
 * @method void setAgentStatus(string $AgentStatus) 设置<p>主机 agent 状态</p><p>枚举值：</p><ul><li>在线： ONLINE</li><li>离线： OFFLINE</li><li>未安装： UNINSTALL</li></ul>
 * @method string getWanIP() 获取<p>公网 IP</p>
 * @method void setWanIP(string $WanIP) 设置<p>公网 IP</p>
 * @method string getPrivateIP() 获取<p>内网 IP</p>
 * @method void setPrivateIP(string $PrivateIP) 设置<p>内网 IP</p>
 * @method array getTagItems() 获取<p>资产标签列表，包含标签 ID、键值、中英文名称和颜色</p>
 * @method void setTagItems(array $TagItems) 设置<p>资产标签列表，包含标签 ID、键值、中英文名称和颜色</p>
 * @method string getQuuid() 获取<p>云主机唯一标识</p>
 * @method void setQuuid(string $Quuid) 设置<p>云主机唯一标识</p>
 * @method integer getRegionId() 获取<p>地域数字 ID</p>
 * @method void setRegionId(integer $RegionId) 设置<p>地域数字 ID</p>
 */
class AIAgentMachineInfo extends AbstractModel
{
    /**
     * @var string <p>机器所属专区类型</p><p>枚举值：</p><ul><li>CVM：云服务器</li><li>BM：黑石</li><li>ECM：边缘计算</li><li>LH：轻量应用服务器</li><li>EKS-NATIVE：TKE原生节点</li><li>Other：混合云专区</li></ul>
     */
    public $MachineType;

    /**
     * @var string <p>主机 agent 状态</p><p>枚举值：</p><ul><li>在线： ONLINE</li><li>离线： OFFLINE</li><li>未安装： UNINSTALL</li></ul>
     */
    public $AgentStatus;

    /**
     * @var string <p>公网 IP</p>
     */
    public $WanIP;

    /**
     * @var string <p>内网 IP</p>
     */
    public $PrivateIP;

    /**
     * @var array <p>资产标签列表，包含标签 ID、键值、中英文名称和颜色</p>
     */
    public $TagItems;

    /**
     * @var string <p>云主机唯一标识</p>
     */
    public $Quuid;

    /**
     * @var integer <p>地域数字 ID</p>
     */
    public $RegionId;

    /**
     * @param string $MachineType <p>机器所属专区类型</p><p>枚举值：</p><ul><li>CVM：云服务器</li><li>BM：黑石</li><li>ECM：边缘计算</li><li>LH：轻量应用服务器</li><li>EKS-NATIVE：TKE原生节点</li><li>Other：混合云专区</li></ul>
     * @param string $AgentStatus <p>主机 agent 状态</p><p>枚举值：</p><ul><li>在线： ONLINE</li><li>离线： OFFLINE</li><li>未安装： UNINSTALL</li></ul>
     * @param string $WanIP <p>公网 IP</p>
     * @param string $PrivateIP <p>内网 IP</p>
     * @param array $TagItems <p>资产标签列表，包含标签 ID、键值、中英文名称和颜色</p>
     * @param string $Quuid <p>云主机唯一标识</p>
     * @param integer $RegionId <p>地域数字 ID</p>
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
        if (array_key_exists("MachineType",$param) and $param["MachineType"] !== null) {
            $this->MachineType = $param["MachineType"];
        }

        if (array_key_exists("AgentStatus",$param) and $param["AgentStatus"] !== null) {
            $this->AgentStatus = $param["AgentStatus"];
        }

        if (array_key_exists("WanIP",$param) and $param["WanIP"] !== null) {
            $this->WanIP = $param["WanIP"];
        }

        if (array_key_exists("PrivateIP",$param) and $param["PrivateIP"] !== null) {
            $this->PrivateIP = $param["PrivateIP"];
        }

        if (array_key_exists("TagItems",$param) and $param["TagItems"] !== null) {
            $this->TagItems = [];
            foreach ($param["TagItems"] as $key => $value){
                $obj = new MiniTagItem();
                $obj->deserialize($value);
                array_push($this->TagItems, $obj);
            }
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }
    }
}
