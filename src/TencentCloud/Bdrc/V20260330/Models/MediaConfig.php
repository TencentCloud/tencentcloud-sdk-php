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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据源配置信息
 *
 * @method string getVpcId() 获取<p>所属 VPC ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
 * @method void setVpcId(string $VpcId) 设置<p>所属 VPC ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
 * @method string getSubnetId() 获取<p>所属子网 ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>所属子网 ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
 * @method string getMountCommand() 获取<p>挂载命令。仅云下 NAS（LOCAL_CFS_AGENT）类型回显完整挂载命令，其余类型为空串。</p><p>默认值：&quot;&quot;</p>
 * @method void setMountCommand(string $MountCommand) 设置<p>挂载命令。仅云下 NAS（LOCAL_CFS_AGENT）类型回显完整挂载命令，其余类型为空串。</p><p>默认值：&quot;&quot;</p>
 * @method string getZone() 获取<p>可用区。</p>
 * @method void setZone(string $Zone) 设置<p>可用区。</p>
 * @method array getOccupiedSubnetIps() 获取<p>该子网已被占用的 IP 列表（由 VpcId、SubnetId 反查得到的跨租户 ENI 占用 IP）。</p>
 * @method void setOccupiedSubnetIps(array $OccupiedSubnetIps) 设置<p>该子网已被占用的 IP 列表（由 VpcId、SubnetId 反查得到的跨租户 ENI 占用 IP）。</p>
 * @method string getScenario() 获取<p>CFS 文件系统场景；AgentSandbox 标识 AgentCFS，其余值或空串表示普通 TurboFS。</p><p>参数格式：AgentSandbox</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScenario(string $Scenario) 设置<p>CFS 文件系统场景；AgentSandbox 标识 AgentCFS，其余值或空串表示普通 TurboFS。</p><p>参数格式：AgentSandbox</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNetworkInterface() 获取<p>挂载点网络形态；CCN 标识挂载点位于 CFS 大账号网络，VPC 或空串表示租户网络。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkInterface(string $NetworkInterface) 设置<p>挂载点网络形态；CCN 标识挂载点位于 CFS 大账号网络，VPC 或空串表示租户网络。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCcnId() 获取<p>CCN 挂载点关联的云联网 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCcnId(string $CcnId) 设置<p>CCN 挂载点关联的云联网 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MediaConfig extends AbstractModel
{
    /**
     * @var string <p>所属 VPC ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
     */
    public $VpcId;

    /**
     * @var string <p>所属子网 ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
     */
    public $SubnetId;

    /**
     * @var string <p>挂载命令。仅云下 NAS（LOCAL_CFS_AGENT）类型回显完整挂载命令，其余类型为空串。</p><p>默认值：&quot;&quot;</p>
     */
    public $MountCommand;

    /**
     * @var string <p>可用区。</p>
     */
    public $Zone;

    /**
     * @var array <p>该子网已被占用的 IP 列表（由 VpcId、SubnetId 反查得到的跨租户 ENI 占用 IP）。</p>
     */
    public $OccupiedSubnetIps;

    /**
     * @var string <p>CFS 文件系统场景；AgentSandbox 标识 AgentCFS，其余值或空串表示普通 TurboFS。</p><p>参数格式：AgentSandbox</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Scenario;

    /**
     * @var string <p>挂载点网络形态；CCN 标识挂载点位于 CFS 大账号网络，VPC 或空串表示租户网络。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkInterface;

    /**
     * @var string <p>CCN 挂载点关联的云联网 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CcnId;

    /**
     * @param string $VpcId <p>所属 VPC ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
     * @param string $SubnetId <p>所属子网 ID。云上 CFS 介质为注册期解析的挂载点网络归属，云下介质为注册时落库值。</p>
     * @param string $MountCommand <p>挂载命令。仅云下 NAS（LOCAL_CFS_AGENT）类型回显完整挂载命令，其余类型为空串。</p><p>默认值：&quot;&quot;</p>
     * @param string $Zone <p>可用区。</p>
     * @param array $OccupiedSubnetIps <p>该子网已被占用的 IP 列表（由 VpcId、SubnetId 反查得到的跨租户 ENI 占用 IP）。</p>
     * @param string $Scenario <p>CFS 文件系统场景；AgentSandbox 标识 AgentCFS，其余值或空串表示普通 TurboFS。</p><p>参数格式：AgentSandbox</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NetworkInterface <p>挂载点网络形态；CCN 标识挂载点位于 CFS 大账号网络，VPC 或空串表示租户网络。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CcnId <p>CCN 挂载点关联的云联网 ID</p>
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("MountCommand",$param) and $param["MountCommand"] !== null) {
            $this->MountCommand = $param["MountCommand"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("OccupiedSubnetIps",$param) and $param["OccupiedSubnetIps"] !== null) {
            $this->OccupiedSubnetIps = $param["OccupiedSubnetIps"];
        }

        if (array_key_exists("Scenario",$param) and $param["Scenario"] !== null) {
            $this->Scenario = $param["Scenario"];
        }

        if (array_key_exists("NetworkInterface",$param) and $param["NetworkInterface"] !== null) {
            $this->NetworkInterface = $param["NetworkInterface"];
        }

        if (array_key_exists("CcnId",$param) and $param["CcnId"] !== null) {
            $this->CcnId = $param["CcnId"];
        }
    }
}
