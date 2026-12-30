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
 * 备份源/恢复目标详情
 *
 * @method string getBackupSourceId() 获取<p>数据源ID</p>
 * @method void setBackupSourceId(string $BackupSourceId) 设置<p>数据源ID</p>
 * @method string getBackupSourceName() 获取<p>数据源名称</p>
 * @method void setBackupSourceName(string $BackupSourceName) 设置<p>数据源名称</p>
 * @method string getResourceType() 获取<p>数据源类型</p><p>枚举值：</p><ul><li>CFS_AGENT： 腾讯云文件存储</li><li>LOCAL_CVM_AGENT： 本地服务器文件（云下虚拟机/物理机）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（云下本地 NAS）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>数据源类型</p><p>枚举值：</p><ul><li>CFS_AGENT： 腾讯云文件存储</li><li>LOCAL_CVM_AGENT： 本地服务器文件（云下虚拟机/物理机）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（云下本地 NAS）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储</li></ul>
 * @method string getAgentStatus() 获取<p>备份客户端状态。仅本地服务器文件（LOCAL_CVM_AGENT）场景有值，其余资源类型为空串。</p><p>枚举值：</p><ul><li>online： 已安装在线</li><li>offline： 已安装离线</li><li>uninstalled： 未安装</li><li>installing： 安装中</li><li>unknown： 未知（agent_status 缺失时兜底）</li></ul>
 * @method void setAgentStatus(string $AgentStatus) 设置<p>备份客户端状态。仅本地服务器文件（LOCAL_CVM_AGENT）场景有值，其余资源类型为空串。</p><p>枚举值：</p><ul><li>online： 已安装在线</li><li>offline： 已安装离线</li><li>uninstalled： 未安装</li><li>installing： 安装中</li><li>unknown： 未知（agent_status 缺失时兜底）</li></ul>
 * @method integer getBackupCount() 获取<p>备份点数量</p>
 * @method void setBackupCount(integer $BackupCount) 设置<p>备份点数量</p>
 * @method string getLatestBackupTime() 获取<p>最近备份时间</p>
 * @method void setLatestBackupTime(string $LatestBackupTime) 设置<p>最近备份时间</p>
 * @method MediaConfig getMediaConfig() 获取<p>数据源注册信息</p>
 * @method void setMediaConfig(MediaConfig $MediaConfig) 设置<p>数据源注册信息</p>
 * @method string getCloudResourceId() 获取<p>数据源对应的腾讯云资源ID</p>
 * @method void setCloudResourceId(string $CloudResourceId) 设置<p>数据源对应的腾讯云资源ID</p>
 * @method string getCreatedTime() 获取<p>创建时间</p>
 * @method void setCreatedTime(string $CreatedTime) 设置<p>创建时间</p>
 * @method string getProductType() 获取<p>数据源对应的产品类型。CFS 资源返回文件系统存储类型；非 CFS 资源无存储类型，返回资源类型标识（resourceType）。</p><p>枚举值：</p><ul><li>SD： CFS标准型</li><li>HP： CFS性能型</li><li>TB： CFS Turbo标准型</li><li>TP： CFS Turbo性能型</li><li>THP： CFS Turbo吞吐型</li><li>CFS_AGENT： 腾讯云文件存储（非 CFS 存储类型时返回）</li><li>LOCAL_CVM_AGENT： 本地服务器（非 CFS 时返回）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（非 CFS 时返回）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储（非 CFS 时返回）</li></ul>
 * @method void setProductType(string $ProductType) 设置<p>数据源对应的产品类型。CFS 资源返回文件系统存储类型；非 CFS 资源无存储类型，返回资源类型标识（resourceType）。</p><p>枚举值：</p><ul><li>SD： CFS标准型</li><li>HP： CFS性能型</li><li>TB： CFS Turbo标准型</li><li>TP： CFS Turbo性能型</li><li>THP： CFS Turbo吞吐型</li><li>CFS_AGENT： 腾讯云文件存储（非 CFS 存储类型时返回）</li><li>LOCAL_CVM_AGENT： 本地服务器（非 CFS 时返回）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（非 CFS 时返回）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储（非 CFS 时返回）</li></ul>
 */
class FileBackupSource extends AbstractModel
{
    /**
     * @var string <p>数据源ID</p>
     */
    public $BackupSourceId;

    /**
     * @var string <p>数据源名称</p>
     */
    public $BackupSourceName;

    /**
     * @var string <p>数据源类型</p><p>枚举值：</p><ul><li>CFS_AGENT： 腾讯云文件存储</li><li>LOCAL_CVM_AGENT： 本地服务器文件（云下虚拟机/物理机）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（云下本地 NAS）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>备份客户端状态。仅本地服务器文件（LOCAL_CVM_AGENT）场景有值，其余资源类型为空串。</p><p>枚举值：</p><ul><li>online： 已安装在线</li><li>offline： 已安装离线</li><li>uninstalled： 未安装</li><li>installing： 安装中</li><li>unknown： 未知（agent_status 缺失时兜底）</li></ul>
     */
    public $AgentStatus;

    /**
     * @var integer <p>备份点数量</p>
     */
    public $BackupCount;

    /**
     * @var string <p>最近备份时间</p>
     */
    public $LatestBackupTime;

    /**
     * @var MediaConfig <p>数据源注册信息</p>
     */
    public $MediaConfig;

    /**
     * @var string <p>数据源对应的腾讯云资源ID</p>
     */
    public $CloudResourceId;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreatedTime;

    /**
     * @var string <p>数据源对应的产品类型。CFS 资源返回文件系统存储类型；非 CFS 资源无存储类型，返回资源类型标识（resourceType）。</p><p>枚举值：</p><ul><li>SD： CFS标准型</li><li>HP： CFS性能型</li><li>TB： CFS Turbo标准型</li><li>TP： CFS Turbo性能型</li><li>THP： CFS Turbo吞吐型</li><li>CFS_AGENT： 腾讯云文件存储（非 CFS 存储类型时返回）</li><li>LOCAL_CVM_AGENT： 本地服务器（非 CFS 时返回）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（非 CFS 时返回）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储（非 CFS 时返回）</li></ul>
     */
    public $ProductType;

    /**
     * @param string $BackupSourceId <p>数据源ID</p>
     * @param string $BackupSourceName <p>数据源名称</p>
     * @param string $ResourceType <p>数据源类型</p><p>枚举值：</p><ul><li>CFS_AGENT： 腾讯云文件存储</li><li>LOCAL_CVM_AGENT： 本地服务器文件（云下虚拟机/物理机）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（云下本地 NAS）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储</li></ul>
     * @param string $AgentStatus <p>备份客户端状态。仅本地服务器文件（LOCAL_CVM_AGENT）场景有值，其余资源类型为空串。</p><p>枚举值：</p><ul><li>online： 已安装在线</li><li>offline： 已安装离线</li><li>uninstalled： 未安装</li><li>installing： 安装中</li><li>unknown： 未知（agent_status 缺失时兜底）</li></ul>
     * @param integer $BackupCount <p>备份点数量</p>
     * @param string $LatestBackupTime <p>最近备份时间</p>
     * @param MediaConfig $MediaConfig <p>数据源注册信息</p>
     * @param string $CloudResourceId <p>数据源对应的腾讯云资源ID</p>
     * @param string $CreatedTime <p>创建时间</p>
     * @param string $ProductType <p>数据源对应的产品类型。CFS 资源返回文件系统存储类型；非 CFS 资源无存储类型，返回资源类型标识（resourceType）。</p><p>枚举值：</p><ul><li>SD： CFS标准型</li><li>HP： CFS性能型</li><li>TB： CFS Turbo标准型</li><li>TP： CFS Turbo性能型</li><li>THP： CFS Turbo吞吐型</li><li>CFS_AGENT： 腾讯云文件存储（非 CFS 存储类型时返回）</li><li>LOCAL_CVM_AGENT： 本地服务器（非 CFS 时返回）</li><li>LOCAL_CFS_AGENT： 非腾讯云文件存储（非 CFS 时返回）</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储（非 CFS 时返回）</li></ul>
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
        if (array_key_exists("BackupSourceId",$param) and $param["BackupSourceId"] !== null) {
            $this->BackupSourceId = $param["BackupSourceId"];
        }

        if (array_key_exists("BackupSourceName",$param) and $param["BackupSourceName"] !== null) {
            $this->BackupSourceName = $param["BackupSourceName"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("AgentStatus",$param) and $param["AgentStatus"] !== null) {
            $this->AgentStatus = $param["AgentStatus"];
        }

        if (array_key_exists("BackupCount",$param) and $param["BackupCount"] !== null) {
            $this->BackupCount = $param["BackupCount"];
        }

        if (array_key_exists("LatestBackupTime",$param) and $param["LatestBackupTime"] !== null) {
            $this->LatestBackupTime = $param["LatestBackupTime"];
        }

        if (array_key_exists("MediaConfig",$param) and $param["MediaConfig"] !== null) {
            $this->MediaConfig = new MediaConfig();
            $this->MediaConfig->deserialize($param["MediaConfig"]);
        }

        if (array_key_exists("CloudResourceId",$param) and $param["CloudResourceId"] !== null) {
            $this->CloudResourceId = $param["CloudResourceId"];
        }

        if (array_key_exists("CreatedTime",$param) and $param["CreatedTime"] !== null) {
            $this->CreatedTime = $param["CreatedTime"];
        }

        if (array_key_exists("ProductType",$param) and $param["ProductType"] !== null) {
            $this->ProductType = $param["ProductType"];
        }
    }
}
