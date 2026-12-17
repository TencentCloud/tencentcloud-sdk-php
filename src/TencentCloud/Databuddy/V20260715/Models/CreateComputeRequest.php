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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateCompute请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID</p>
 * @method string getResourceName() 获取<p>计算资源名称，字母、数字、下划线，最大 128 字符</p>
 * @method void setResourceName(string $ResourceName) 设置<p>计算资源名称，字母、数字、下划线，最大 128 字符</p>
 * @method integer getResourceType() 获取计算资源类型，必填，无默认值，需显式指定下列取值之一。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）。需创建带引擎内核的集群（如 Spark）请传 3，并配合 Config.ClusterType 字段
 * @method void setResourceType(integer $ResourceType) 设置计算资源类型，必填，无默认值，需显式指定下列取值之一。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）。需创建带引擎内核的集群（如 Spark）请传 3，并配合 Config.ClusterType 字段
 * @method string getBillType() 获取计费模式。枚举值：postpaid（按量计费，默认值）、prepaid（包年包月）。规则：取值 prepaid 时必须同时传 PayInfo（TimeSpan 取 1~120）；取值 postpaid 时不应传 PayInfo；不传默认 postpaid
 * @method void setBillType(string $BillType) 设置计费模式。枚举值：postpaid（按量计费，默认值）、prepaid（包年包月）。规则：取值 prepaid 时必须同时传 PayInfo（TimeSpan 取 1~120）；取值 postpaid 时不应传 PayInfo；不传默认 postpaid
 * @method ComputeConfig getConfig() 获取<p>资源配置信息</p>
 * @method void setConfig(ComputeConfig $Config) 设置<p>资源配置信息</p>
 * @method integer getCreateType() 获取资源创建方式，可选，不传默认为 0。枚举值：0（未指定）、1（仅创建，集群创建后不自动启动）、2（创建并启动，集群创建后自动拉起）。0 与 1 行为一致，均为仅创建；ResourceType=2（作业集群）时后端强制按 2 处理，此参数不生效
 * @method void setCreateType(integer $CreateType) 设置资源创建方式，可选，不传默认为 0。枚举值：0（未指定）、1（仅创建，集群创建后不自动启动）、2（创建并启动，集群创建后自动拉起）。0 与 1 行为一致，均为仅创建；ResourceType=2（作业集群）时后端强制按 2 处理，此参数不生效
 * @method string getDescription() 获取<p>描述信息，最大 300 字符，可选</p>
 * @method void setDescription(string $Description) 设置<p>描述信息，最大 300 字符，可选</p>
 * @method string getEngineId() 获取引擎 ID，仅包年包月（BillType=prepaid）场景需要传入：Ray 集群传在 DLC 购买页预创建的引擎 ID，TCHouse-D（ClusterType=DORIS）集群传在 TCHouse-D 购买页预生成的集群 ID；按量计费（postpaid）场景无需传入，由平台自动创建引擎
 * @method void setEngineId(string $EngineId) 设置引擎 ID，仅包年包月（BillType=prepaid）场景需要传入：Ray 集群传在 DLC 购买页预创建的引擎 ID，TCHouse-D（ClusterType=DORIS）集群传在 TCHouse-D 购买页预生成的集群 ID；按量计费（postpaid）场景无需传入，由平台自动创建引擎
 * @method string getEngineVersion() 获取引擎镜像版本，可选。对应引擎镜像 ID，如 "Standard-S 1.1"、"Ai-Universal"。不传默认使用最新版本；传入时需在配置的镜像列表中存在，否则报错
 * @method void setEngineVersion(string $EngineVersion) 设置引擎镜像版本，可选。对应引擎镜像 ID，如 "Standard-S 1.1"、"Ai-Universal"。不传默认使用最新版本；传入时需在配置的镜像列表中存在，否则报错
 * @method PayInfoOpenAPI getPayInfo() 获取付费信息，仅 BillType=prepaid（包年包月）时必填，postpaid 时不应传。TimeSpan：购买时长，必填，1~120；TimeUnit：时长单位，m-月（默认）、y-年；AutoRenew：续费方式，0-手动续费（默认）、1-自动续费、2-明确不续费
 * @method void setPayInfo(PayInfoOpenAPI $PayInfo) 设置付费信息，仅 BillType=prepaid（包年包月）时必填，postpaid 时不应传。TimeSpan：购买时长，必填，1~120；TimeUnit：时长单位，m-月（默认）、y-年；AutoRenew：续费方式，0-手动续费（默认）、1-自动续费、2-明确不续费
 */
class CreateComputeRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string <p>计算资源名称，字母、数字、下划线，最大 128 字符</p>
     */
    public $ResourceName;

    /**
     * @var integer 计算资源类型，必填，无默认值，需显式指定下列取值之一。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）。需创建带引擎内核的集群（如 Spark）请传 3，并配合 Config.ClusterType 字段
     */
    public $ResourceType;

    /**
     * @var string 计费模式。枚举值：postpaid（按量计费，默认值）、prepaid（包年包月）。规则：取值 prepaid 时必须同时传 PayInfo（TimeSpan 取 1~120）；取值 postpaid 时不应传 PayInfo；不传默认 postpaid
     */
    public $BillType;

    /**
     * @var ComputeConfig <p>资源配置信息</p>
     */
    public $Config;

    /**
     * @var integer 资源创建方式，可选，不传默认为 0。枚举值：0（未指定）、1（仅创建，集群创建后不自动启动）、2（创建并启动，集群创建后自动拉起）。0 与 1 行为一致，均为仅创建；ResourceType=2（作业集群）时后端强制按 2 处理，此参数不生效
     */
    public $CreateType;

    /**
     * @var string <p>描述信息，最大 300 字符，可选</p>
     */
    public $Description;

    /**
     * @var string 引擎 ID，仅包年包月（BillType=prepaid）场景需要传入：Ray 集群传在 DLC 购买页预创建的引擎 ID，TCHouse-D（ClusterType=DORIS）集群传在 TCHouse-D 购买页预生成的集群 ID；按量计费（postpaid）场景无需传入，由平台自动创建引擎
     */
    public $EngineId;

    /**
     * @var string 引擎镜像版本，可选。对应引擎镜像 ID，如 "Standard-S 1.1"、"Ai-Universal"。不传默认使用最新版本；传入时需在配置的镜像列表中存在，否则报错
     */
    public $EngineVersion;

    /**
     * @var PayInfoOpenAPI 付费信息，仅 BillType=prepaid（包年包月）时必填，postpaid 时不应传。TimeSpan：购买时长，必填，1~120；TimeUnit：时长单位，m-月（默认）、y-年；AutoRenew：续费方式，0-手动续费（默认）、1-自动续费、2-明确不续费
     */
    public $PayInfo;

    /**
     * @param string $WorkspaceId <p>工作空间 ID</p>
     * @param string $ResourceName <p>计算资源名称，字母、数字、下划线，最大 128 字符</p>
     * @param integer $ResourceType 计算资源类型，必填，无默认值，需显式指定下列取值之一。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）。需创建带引擎内核的集群（如 Spark）请传 3，并配合 Config.ClusterType 字段
     * @param string $BillType 计费模式。枚举值：postpaid（按量计费，默认值）、prepaid（包年包月）。规则：取值 prepaid 时必须同时传 PayInfo（TimeSpan 取 1~120）；取值 postpaid 时不应传 PayInfo；不传默认 postpaid
     * @param ComputeConfig $Config <p>资源配置信息</p>
     * @param integer $CreateType 资源创建方式，可选，不传默认为 0。枚举值：0（未指定）、1（仅创建，集群创建后不自动启动）、2（创建并启动，集群创建后自动拉起）。0 与 1 行为一致，均为仅创建；ResourceType=2（作业集群）时后端强制按 2 处理，此参数不生效
     * @param string $Description <p>描述信息，最大 300 字符，可选</p>
     * @param string $EngineId 引擎 ID，仅包年包月（BillType=prepaid）场景需要传入：Ray 集群传在 DLC 购买页预创建的引擎 ID，TCHouse-D（ClusterType=DORIS）集群传在 TCHouse-D 购买页预生成的集群 ID；按量计费（postpaid）场景无需传入，由平台自动创建引擎
     * @param string $EngineVersion 引擎镜像版本，可选。对应引擎镜像 ID，如 "Standard-S 1.1"、"Ai-Universal"。不传默认使用最新版本；传入时需在配置的镜像列表中存在，否则报错
     * @param PayInfoOpenAPI $PayInfo 付费信息，仅 BillType=prepaid（包年包月）时必填，postpaid 时不应传。TimeSpan：购买时长，必填，1~120；TimeUnit：时长单位，m-月（默认）、y-年；AutoRenew：续费方式，0-手动续费（默认）、1-自动续费、2-明确不续费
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("BillType",$param) and $param["BillType"] !== null) {
            $this->BillType = $param["BillType"];
        }

        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new ComputeConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("CreateType",$param) and $param["CreateType"] !== null) {
            $this->CreateType = $param["CreateType"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("EngineId",$param) and $param["EngineId"] !== null) {
            $this->EngineId = $param["EngineId"];
        }

        if (array_key_exists("EngineVersion",$param) and $param["EngineVersion"] !== null) {
            $this->EngineVersion = $param["EngineVersion"];
        }

        if (array_key_exists("PayInfo",$param) and $param["PayInfo"] !== null) {
            $this->PayInfo = new PayInfoOpenAPI();
            $this->PayInfo->deserialize($param["PayInfo"]);
        }
    }
}
