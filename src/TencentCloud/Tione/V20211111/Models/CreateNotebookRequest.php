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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateNotebook请求参数结构体
 *
 * @method string getName() 获取<p>名称。不超过60个字符，仅支持中英文、数字、下划线&quot;_&quot;、短横&quot;-&quot;，只能以中英文、数字开头</p>
 * @method void setName(string $Name) 设置<p>名称。不超过60个字符，仅支持中英文、数字、下划线&quot;_&quot;、短横&quot;-&quot;，只能以中英文、数字开头</p>
 * @method string getChargeType() 获取<p>计算资源付费模式 ，可选值为：<br>PREPAID：预付费，即包年包月<br>POSTPAID_BY_HOUR：按小时后付费</p>
 * @method void setChargeType(string $ChargeType) 设置<p>计算资源付费模式 ，可选值为：<br>PREPAID：预付费，即包年包月<br>POSTPAID_BY_HOUR：按小时后付费</p>
 * @method ResourceConf getResourceConf() 获取<p>计算资源配置</p>
 * @method void setResourceConf(ResourceConf $ResourceConf) 设置<p>计算资源配置</p>
 * @method boolean getLogEnable() 获取<p>是否上报日志</p>
 * @method void setLogEnable(boolean $LogEnable) 设置<p>是否上报日志</p>
 * @method boolean getRootAccess() 获取<p>是否ROOT权限</p>
 * @method void setRootAccess(boolean $RootAccess) 设置<p>是否ROOT权限</p>
 * @method boolean getAutoStopping() 获取<p>是否自动停止</p>
 * @method void setAutoStopping(boolean $AutoStopping) 设置<p>是否自动停止</p>
 * @method boolean getDirectInternetAccess() 获取<p>是否访问公网</p>
 * @method void setDirectInternetAccess(boolean $DirectInternetAccess) 设置<p>是否访问公网</p>
 * @method string getTiProjectId() 获取<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
 * @method string getResourceGroupId() 获取<p>资源组ID(for预付费)</p>
 * @method void setResourceGroupId(string $ResourceGroupId) 设置<p>资源组ID(for预付费)</p>
 * @method string getVpcId() 获取<p>Vpc-Id</p>
 * @method void setVpcId(string $VpcId) 设置<p>Vpc-Id</p>
 * @method string getSubnetId() 获取<p>子网Id</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网Id</p>
 * @method string getVolumeSourceType() 获取<p>存储的类型。取值包含：<br>FREE：预付费的免费存储<br>CLOUD_PREMIUM：高性能云硬盘<br>CLOUD_SSD：SSD云硬盘<br>CFS：CFS存储<br>CFS_TURBO：CFS Turbo存储<br>GooseFSx：GooseFSx存储</p>
 * @method void setVolumeSourceType(string $VolumeSourceType) 设置<p>存储的类型。取值包含：<br>FREE：预付费的免费存储<br>CLOUD_PREMIUM：高性能云硬盘<br>CLOUD_SSD：SSD云硬盘<br>CFS：CFS存储<br>CFS_TURBO：CFS Turbo存储<br>GooseFSx：GooseFSx存储</p>
 * @method integer getVolumeSizeInGB() 获取<p>云硬盘存储卷大小，单位GB</p>
 * @method void setVolumeSizeInGB(integer $VolumeSizeInGB) 设置<p>云硬盘存储卷大小，单位GB</p>
 * @method CFSConfig getVolumeSourceCFS() 获取<p>CFS存储的配置</p>
 * @method void setVolumeSourceCFS(CFSConfig $VolumeSourceCFS) 设置<p>CFS存储的配置</p>
 * @method LogConfig getLogConfig() 获取<p>日志配置</p>
 * @method void setLogConfig(LogConfig $LogConfig) 设置<p>日志配置</p>
 * @method string getLifecycleScriptId() 获取<p>生命周期脚本的ID</p>
 * @method void setLifecycleScriptId(string $LifecycleScriptId) 设置<p>生命周期脚本的ID</p>
 * @method string getDefaultCodeRepoId() 获取<p>默认GIT存储库的ID</p>
 * @method void setDefaultCodeRepoId(string $DefaultCodeRepoId) 设置<p>默认GIT存储库的ID</p>
 * @method array getAdditionalCodeRepoIds() 获取<p>其他GIT存储库的ID，最多3个</p>
 * @method void setAdditionalCodeRepoIds(array $AdditionalCodeRepoIds) 设置<p>其他GIT存储库的ID，最多3个</p>
 * @method integer getAutomaticStopTime() 获取<p>自动停止时间，单位小时</p>
 * @method void setAutomaticStopTime(integer $AutomaticStopTime) 设置<p>自动停止时间，单位小时</p>
 * @method array getTags() 获取<p>标签配置</p>
 * @method void setTags(array $Tags) 设置<p>标签配置</p>
 * @method array getDataConfigs() 获取<p>数据存储挂载配置</p>
 * @method void setDataConfigs(array $DataConfigs) 设置<p>数据存储挂载配置</p>
 * @method ImageInfo getImageInfo() 获取<p>镜像信息</p>
 * @method void setImageInfo(ImageInfo $ImageInfo) 设置<p>镜像信息</p>
 * @method string getImageType() 获取<p>镜像类型，包括SYSTEM、TCR、CCR</p>
 * @method void setImageType(string $ImageType) 设置<p>镜像类型，包括SYSTEM、TCR、CCR</p>
 * @method SSHConfig getSSHConfig() 获取<p>SSH配置信息</p>
 * @method void setSSHConfig(SSHConfig $SSHConfig) 设置<p>SSH配置信息</p>
 * @method GooseFS getVolumeSourceGooseFS() 获取<p>GooseFS存储配置</p>
 * @method void setVolumeSourceGooseFS(GooseFS $VolumeSourceGooseFS) 设置<p>GooseFS存储配置</p>
 * @method array getEnvs() 获取<p>自定义环境变量</p>
 * @method void setEnvs(array $Envs) 设置<p>自定义环境变量</p>
 * @method ExposePortConfig getExposePortConfig() 获取<p>暴露开发机服务端口信息</p>
 * @method void setExposePortConfig(ExposePortConfig $ExposePortConfig) 设置<p>暴露开发机服务端口信息</p>
 * @method SystemDiskConfig getSystemDiskConfig() 获取<p>系统盘信息</p>
 * @method void setSystemDiskConfig(SystemDiskConfig $SystemDiskConfig) 设置<p>系统盘信息</p>
 * @method string getDescription() 获取<p>描述</p>
 * @method void setDescription(string $Description) 设置<p>描述</p>
 * @method IsaacSimConfig getIsaacSimConfig() 获取<p>Isaac Sim GUI 配置</p>
 * @method void setIsaacSimConfig(IsaacSimConfig $IsaacSimConfig) 设置<p>Isaac Sim GUI 配置</p>
 * @method WorkerConfig getWorkerConfig() 获取<p>开发机 worker 配置</p>
 * @method void setWorkerConfig(WorkerConfig $WorkerConfig) 设置<p>开发机 worker 配置</p>
 * @method ResourceSupplyAttribute getResourceSupplyAttribute() 获取<p>资源供应属性</p>
 * @method void setResourceSupplyAttribute(ResourceSupplyAttribute $ResourceSupplyAttribute) 设置<p>资源供应属性</p>
 * @method array getQueues() 获取<p>队列ID</p>
 * @method void setQueues(array $Queues) 设置<p>队列ID</p>
 */
class CreateNotebookRequest extends AbstractModel
{
    /**
     * @var string <p>名称。不超过60个字符，仅支持中英文、数字、下划线&quot;_&quot;、短横&quot;-&quot;，只能以中英文、数字开头</p>
     */
    public $Name;

    /**
     * @var string <p>计算资源付费模式 ，可选值为：<br>PREPAID：预付费，即包年包月<br>POSTPAID_BY_HOUR：按小时后付费</p>
     */
    public $ChargeType;

    /**
     * @var ResourceConf <p>计算资源配置</p>
     */
    public $ResourceConf;

    /**
     * @var boolean <p>是否上报日志</p>
     */
    public $LogEnable;

    /**
     * @var boolean <p>是否ROOT权限</p>
     */
    public $RootAccess;

    /**
     * @var boolean <p>是否自动停止</p>
     */
    public $AutoStopping;

    /**
     * @var boolean <p>是否访问公网</p>
     */
    public $DirectInternetAccess;

    /**
     * @var string <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>资源组ID(for预付费)</p>
     */
    public $ResourceGroupId;

    /**
     * @var string <p>Vpc-Id</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网Id</p>
     */
    public $SubnetId;

    /**
     * @var string <p>存储的类型。取值包含：<br>FREE：预付费的免费存储<br>CLOUD_PREMIUM：高性能云硬盘<br>CLOUD_SSD：SSD云硬盘<br>CFS：CFS存储<br>CFS_TURBO：CFS Turbo存储<br>GooseFSx：GooseFSx存储</p>
     */
    public $VolumeSourceType;

    /**
     * @var integer <p>云硬盘存储卷大小，单位GB</p>
     */
    public $VolumeSizeInGB;

    /**
     * @var CFSConfig <p>CFS存储的配置</p>
     */
    public $VolumeSourceCFS;

    /**
     * @var LogConfig <p>日志配置</p>
     */
    public $LogConfig;

    /**
     * @var string <p>生命周期脚本的ID</p>
     */
    public $LifecycleScriptId;

    /**
     * @var string <p>默认GIT存储库的ID</p>
     */
    public $DefaultCodeRepoId;

    /**
     * @var array <p>其他GIT存储库的ID，最多3个</p>
     */
    public $AdditionalCodeRepoIds;

    /**
     * @var integer <p>自动停止时间，单位小时</p>
     */
    public $AutomaticStopTime;

    /**
     * @var array <p>标签配置</p>
     */
    public $Tags;

    /**
     * @var array <p>数据存储挂载配置</p>
     */
    public $DataConfigs;

    /**
     * @var ImageInfo <p>镜像信息</p>
     */
    public $ImageInfo;

    /**
     * @var string <p>镜像类型，包括SYSTEM、TCR、CCR</p>
     */
    public $ImageType;

    /**
     * @var SSHConfig <p>SSH配置信息</p>
     */
    public $SSHConfig;

    /**
     * @var GooseFS <p>GooseFS存储配置</p>
     */
    public $VolumeSourceGooseFS;

    /**
     * @var array <p>自定义环境变量</p>
     */
    public $Envs;

    /**
     * @var ExposePortConfig <p>暴露开发机服务端口信息</p>
     */
    public $ExposePortConfig;

    /**
     * @var SystemDiskConfig <p>系统盘信息</p>
     */
    public $SystemDiskConfig;

    /**
     * @var string <p>描述</p>
     */
    public $Description;

    /**
     * @var IsaacSimConfig <p>Isaac Sim GUI 配置</p>
     */
    public $IsaacSimConfig;

    /**
     * @var WorkerConfig <p>开发机 worker 配置</p>
     */
    public $WorkerConfig;

    /**
     * @var ResourceSupplyAttribute <p>资源供应属性</p>
     */
    public $ResourceSupplyAttribute;

    /**
     * @var array <p>队列ID</p>
     */
    public $Queues;

    /**
     * @param string $Name <p>名称。不超过60个字符，仅支持中英文、数字、下划线&quot;_&quot;、短横&quot;-&quot;，只能以中英文、数字开头</p>
     * @param string $ChargeType <p>计算资源付费模式 ，可选值为：<br>PREPAID：预付费，即包年包月<br>POSTPAID_BY_HOUR：按小时后付费</p>
     * @param ResourceConf $ResourceConf <p>计算资源配置</p>
     * @param boolean $LogEnable <p>是否上报日志</p>
     * @param boolean $RootAccess <p>是否ROOT权限</p>
     * @param boolean $AutoStopping <p>是否自动停止</p>
     * @param boolean $DirectInternetAccess <p>是否访问公网</p>
     * @param string $TiProjectId <p>TI工作空间ID</p><p>使用非默认空间必须填写工作空间ID，使用默认空间无需填写工作空间ID。</p>
     * @param string $ResourceGroupId <p>资源组ID(for预付费)</p>
     * @param string $VpcId <p>Vpc-Id</p>
     * @param string $SubnetId <p>子网Id</p>
     * @param string $VolumeSourceType <p>存储的类型。取值包含：<br>FREE：预付费的免费存储<br>CLOUD_PREMIUM：高性能云硬盘<br>CLOUD_SSD：SSD云硬盘<br>CFS：CFS存储<br>CFS_TURBO：CFS Turbo存储<br>GooseFSx：GooseFSx存储</p>
     * @param integer $VolumeSizeInGB <p>云硬盘存储卷大小，单位GB</p>
     * @param CFSConfig $VolumeSourceCFS <p>CFS存储的配置</p>
     * @param LogConfig $LogConfig <p>日志配置</p>
     * @param string $LifecycleScriptId <p>生命周期脚本的ID</p>
     * @param string $DefaultCodeRepoId <p>默认GIT存储库的ID</p>
     * @param array $AdditionalCodeRepoIds <p>其他GIT存储库的ID，最多3个</p>
     * @param integer $AutomaticStopTime <p>自动停止时间，单位小时</p>
     * @param array $Tags <p>标签配置</p>
     * @param array $DataConfigs <p>数据存储挂载配置</p>
     * @param ImageInfo $ImageInfo <p>镜像信息</p>
     * @param string $ImageType <p>镜像类型，包括SYSTEM、TCR、CCR</p>
     * @param SSHConfig $SSHConfig <p>SSH配置信息</p>
     * @param GooseFS $VolumeSourceGooseFS <p>GooseFS存储配置</p>
     * @param array $Envs <p>自定义环境变量</p>
     * @param ExposePortConfig $ExposePortConfig <p>暴露开发机服务端口信息</p>
     * @param SystemDiskConfig $SystemDiskConfig <p>系统盘信息</p>
     * @param string $Description <p>描述</p>
     * @param IsaacSimConfig $IsaacSimConfig <p>Isaac Sim GUI 配置</p>
     * @param WorkerConfig $WorkerConfig <p>开发机 worker 配置</p>
     * @param ResourceSupplyAttribute $ResourceSupplyAttribute <p>资源供应属性</p>
     * @param array $Queues <p>队列ID</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }

        if (array_key_exists("ResourceConf",$param) and $param["ResourceConf"] !== null) {
            $this->ResourceConf = new ResourceConf();
            $this->ResourceConf->deserialize($param["ResourceConf"]);
        }

        if (array_key_exists("LogEnable",$param) and $param["LogEnable"] !== null) {
            $this->LogEnable = $param["LogEnable"];
        }

        if (array_key_exists("RootAccess",$param) and $param["RootAccess"] !== null) {
            $this->RootAccess = $param["RootAccess"];
        }

        if (array_key_exists("AutoStopping",$param) and $param["AutoStopping"] !== null) {
            $this->AutoStopping = $param["AutoStopping"];
        }

        if (array_key_exists("DirectInternetAccess",$param) and $param["DirectInternetAccess"] !== null) {
            $this->DirectInternetAccess = $param["DirectInternetAccess"];
        }

        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("ResourceGroupId",$param) and $param["ResourceGroupId"] !== null) {
            $this->ResourceGroupId = $param["ResourceGroupId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VolumeSourceType",$param) and $param["VolumeSourceType"] !== null) {
            $this->VolumeSourceType = $param["VolumeSourceType"];
        }

        if (array_key_exists("VolumeSizeInGB",$param) and $param["VolumeSizeInGB"] !== null) {
            $this->VolumeSizeInGB = $param["VolumeSizeInGB"];
        }

        if (array_key_exists("VolumeSourceCFS",$param) and $param["VolumeSourceCFS"] !== null) {
            $this->VolumeSourceCFS = new CFSConfig();
            $this->VolumeSourceCFS->deserialize($param["VolumeSourceCFS"]);
        }

        if (array_key_exists("LogConfig",$param) and $param["LogConfig"] !== null) {
            $this->LogConfig = new LogConfig();
            $this->LogConfig->deserialize($param["LogConfig"]);
        }

        if (array_key_exists("LifecycleScriptId",$param) and $param["LifecycleScriptId"] !== null) {
            $this->LifecycleScriptId = $param["LifecycleScriptId"];
        }

        if (array_key_exists("DefaultCodeRepoId",$param) and $param["DefaultCodeRepoId"] !== null) {
            $this->DefaultCodeRepoId = $param["DefaultCodeRepoId"];
        }

        if (array_key_exists("AdditionalCodeRepoIds",$param) and $param["AdditionalCodeRepoIds"] !== null) {
            $this->AdditionalCodeRepoIds = $param["AdditionalCodeRepoIds"];
        }

        if (array_key_exists("AutomaticStopTime",$param) and $param["AutomaticStopTime"] !== null) {
            $this->AutomaticStopTime = $param["AutomaticStopTime"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("DataConfigs",$param) and $param["DataConfigs"] !== null) {
            $this->DataConfigs = [];
            foreach ($param["DataConfigs"] as $key => $value){
                $obj = new DataConfig();
                $obj->deserialize($value);
                array_push($this->DataConfigs, $obj);
            }
        }

        if (array_key_exists("ImageInfo",$param) and $param["ImageInfo"] !== null) {
            $this->ImageInfo = new ImageInfo();
            $this->ImageInfo->deserialize($param["ImageInfo"]);
        }

        if (array_key_exists("ImageType",$param) and $param["ImageType"] !== null) {
            $this->ImageType = $param["ImageType"];
        }

        if (array_key_exists("SSHConfig",$param) and $param["SSHConfig"] !== null) {
            $this->SSHConfig = new SSHConfig();
            $this->SSHConfig->deserialize($param["SSHConfig"]);
        }

        if (array_key_exists("VolumeSourceGooseFS",$param) and $param["VolumeSourceGooseFS"] !== null) {
            $this->VolumeSourceGooseFS = new GooseFS();
            $this->VolumeSourceGooseFS->deserialize($param["VolumeSourceGooseFS"]);
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = [];
            foreach ($param["Envs"] as $key => $value){
                $obj = new EnvVar();
                $obj->deserialize($value);
                array_push($this->Envs, $obj);
            }
        }

        if (array_key_exists("ExposePortConfig",$param) and $param["ExposePortConfig"] !== null) {
            $this->ExposePortConfig = new ExposePortConfig();
            $this->ExposePortConfig->deserialize($param["ExposePortConfig"]);
        }

        if (array_key_exists("SystemDiskConfig",$param) and $param["SystemDiskConfig"] !== null) {
            $this->SystemDiskConfig = new SystemDiskConfig();
            $this->SystemDiskConfig->deserialize($param["SystemDiskConfig"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("IsaacSimConfig",$param) and $param["IsaacSimConfig"] !== null) {
            $this->IsaacSimConfig = new IsaacSimConfig();
            $this->IsaacSimConfig->deserialize($param["IsaacSimConfig"]);
        }

        if (array_key_exists("WorkerConfig",$param) and $param["WorkerConfig"] !== null) {
            $this->WorkerConfig = new WorkerConfig();
            $this->WorkerConfig->deserialize($param["WorkerConfig"]);
        }

        if (array_key_exists("ResourceSupplyAttribute",$param) and $param["ResourceSupplyAttribute"] !== null) {
            $this->ResourceSupplyAttribute = new ResourceSupplyAttribute();
            $this->ResourceSupplyAttribute->deserialize($param["ResourceSupplyAttribute"]);
        }

        if (array_key_exists("Queues",$param) and $param["Queues"] !== null) {
            $this->Queues = $param["Queues"];
        }
    }
}
