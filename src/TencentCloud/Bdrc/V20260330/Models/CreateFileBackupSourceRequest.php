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
 * CreateFileBackupSource请求参数结构体
 *
 * @method string getResourceType() 获取<p>资源类型（值域=BrcProductType）：云上仅 CFS_AGENT；云下 LOCAL_CVM_AGENT / LOCAL_CFS_AGENT / LOCAL_COS_AGENT。本接口不支持 CVM_AGENT/COS_AGENT。</p><p>枚举值：</p><ul><li>CFS_AGENT： 文件系统备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型（值域=BrcProductType）：云上仅 CFS_AGENT；云下 LOCAL_CVM_AGENT / LOCAL_CFS_AGENT / LOCAL_COS_AGENT。本接口不支持 CVM_AGENT/COS_AGENT。</p><p>枚举值：</p><ul><li>CFS_AGENT： 文件系统备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul>
 * @method string getResourceId() 获取<p>云上资源 ID：ResourceType=CFS_AGENT 时必填，为 CFS 文件系统 ID（cfs-xxx）；云下资源（LOCAL_*_AGENT）无需传入</p>
 * @method void setResourceId(string $ResourceId) 设置<p>云上资源 ID：ResourceType=CFS_AGENT 时必填，为 CFS 文件系统 ID（cfs-xxx）；云下资源（LOCAL_*_AGENT）无需传入</p>
 * @method string getBackupSourceName() 获取<p>备份源名称，最长128个字符</p>
 * @method void setBackupSourceName(string $BackupSourceName) 设置<p>备份源名称，最长128个字符</p>
 * @method string getVpcId() 获取<p>备份代理与资源网络打通所用 VPC ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署 VPC</p>
 * @method void setVpcId(string $VpcId) 设置<p>备份代理与资源网络打通所用 VPC ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署 VPC</p>
 * @method string getSubnetId() 获取<p>备份代理与资源网络打通所用子网 ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署子网</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>备份代理与资源网络打通所用子网 ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署子网</p>
 * @method FileStorageConfig getFileStorageConfig() 获取<p>云下 NAS 连接配置，ResourceType=LOCAL_CFS_AGENT 时必填；云上 CFS_AGENT 可选，不传则后端自动解析挂载，传入则以自定义挂载命令覆盖挂载段</p>
 * @method void setFileStorageConfig(FileStorageConfig $FileStorageConfig) 设置<p>云下 NAS 连接配置，ResourceType=LOCAL_CFS_AGENT 时必填；云上 CFS_AGENT 可选，不传则后端自动解析挂载，传入则以自定义挂载命令覆盖挂载段</p>
 */
class CreateFileBackupSourceRequest extends AbstractModel
{
    /**
     * @var string <p>资源类型（值域=BrcProductType）：云上仅 CFS_AGENT；云下 LOCAL_CVM_AGENT / LOCAL_CFS_AGENT / LOCAL_COS_AGENT。本接口不支持 CVM_AGENT/COS_AGENT。</p><p>枚举值：</p><ul><li>CFS_AGENT： 文件系统备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>云上资源 ID：ResourceType=CFS_AGENT 时必填，为 CFS 文件系统 ID（cfs-xxx）；云下资源（LOCAL_*_AGENT）无需传入</p>
     */
    public $ResourceId;

    /**
     * @var string <p>备份源名称，最长128个字符</p>
     */
    public $BackupSourceName;

    /**
     * @var string <p>备份代理与资源网络打通所用 VPC ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署 VPC</p>
     */
    public $VpcId;

    /**
     * @var string <p>备份代理与资源网络打通所用子网 ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署子网</p>
     */
    public $SubnetId;

    /**
     * @var FileStorageConfig <p>云下 NAS 连接配置，ResourceType=LOCAL_CFS_AGENT 时必填；云上 CFS_AGENT 可选，不传则后端自动解析挂载，传入则以自定义挂载命令覆盖挂载段</p>
     */
    public $FileStorageConfig;

    /**
     * @param string $ResourceType <p>资源类型（值域=BrcProductType）：云上仅 CFS_AGENT；云下 LOCAL_CVM_AGENT / LOCAL_CFS_AGENT / LOCAL_COS_AGENT。本接口不支持 CVM_AGENT/COS_AGENT。</p><p>枚举值：</p><ul><li>CFS_AGENT： 文件系统备份</li><li>LOCAL_CVM_AGENT： 云下本地虚拟机/物理机备份</li><li>LOCAL_CFS_AGENT： 云下本地NAS备份</li><li>LOCAL_COS_AGENT： 云下/第三方对象存储备份</li></ul>
     * @param string $ResourceId <p>云上资源 ID：ResourceType=CFS_AGENT 时必填，为 CFS 文件系统 ID（cfs-xxx）；云下资源（LOCAL_*_AGENT）无需传入</p>
     * @param string $BackupSourceName <p>备份源名称，最长128个字符</p>
     * @param string $VpcId <p>备份代理与资源网络打通所用 VPC ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署 VPC</p>
     * @param string $SubnetId <p>备份代理与资源网络打通所用子网 ID：云上 CFS_AGENT 作为网络锚点（可选，缺省经挂载点解析）；云下为代理部署子网</p>
     * @param FileStorageConfig $FileStorageConfig <p>云下 NAS 连接配置，ResourceType=LOCAL_CFS_AGENT 时必填；云上 CFS_AGENT 可选，不传则后端自动解析挂载，传入则以自定义挂载命令覆盖挂载段</p>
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
        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("BackupSourceName",$param) and $param["BackupSourceName"] !== null) {
            $this->BackupSourceName = $param["BackupSourceName"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("FileStorageConfig",$param) and $param["FileStorageConfig"] !== null) {
            $this->FileStorageConfig = new FileStorageConfig();
            $this->FileStorageConfig->deserialize($param["FileStorageConfig"]);
        }
    }
}
