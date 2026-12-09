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
namespace TencentCloud\Oceanus\V20190422\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateJob请求参数结构体
 *
 * @method string getName() 获取<p>作业名称，允许输入长度小于50个字符的中文、英文、数字、-（横线）、_（下划线）、.（点），且符号必须半角字符。注意作业名不能和现有作业同名</p>
 * @method void setName(string $Name) 设置<p>作业名称，允许输入长度小于50个字符的中文、英文、数字、-（横线）、_（下划线）、.（点），且符号必须半角字符。注意作业名不能和现有作业同名</p>
 * @method integer getJobType() 获取<p>作业的类型，1 表示 SQL 作业，2 表示 JAR 作业</p>
 * @method void setJobType(integer $JobType) 设置<p>作业的类型，1 表示 SQL 作业，2 表示 JAR 作业</p>
 * @method integer getClusterType() 获取<p>集群的类型，1 表示共享集群，2 表示独享集群</p>
 * @method void setClusterType(integer $ClusterType) 设置<p>集群的类型，1 表示共享集群，2 表示独享集群</p>
 * @method string getClusterId() 获取<p>当 ClusterType=2 时，必选，用来指定该作业提交的独享集群 ID</p>
 * @method void setClusterId(string $ClusterId) 设置<p>当 ClusterType=2 时，必选，用来指定该作业提交的独享集群 ID</p>
 * @method integer getCuMem() 获取<p>设置每 CU 的内存规格，单位为 GB，支持 2、4、8、16（需申请开通白名单后使用）。默认为 4，即 1 CU 对应 4 GB 的运行内存</p>
 * @method void setCuMem(integer $CuMem) 设置<p>设置每 CU 的内存规格，单位为 GB，支持 2、4、8、16（需申请开通白名单后使用）。默认为 4，即 1 CU 对应 4 GB 的运行内存</p>
 * @method string getRemark() 获取<p>作业的备注信息，可以随意设置</p>
 * @method void setRemark(string $Remark) 设置<p>作业的备注信息，可以随意设置</p>
 * @method string getFolderId() 获取<p>作业名所属文件夹ID，根目录为&quot;root&quot;</p>
 * @method void setFolderId(string $FolderId) 设置<p>作业名所属文件夹ID，根目录为&quot;root&quot;</p>
 * @method string getFlinkVersion() 获取<p>作业运行的Flink版本</p>
 * @method void setFlinkVersion(string $FlinkVersion) 设置<p>作业运行的Flink版本</p>
 * @method string getWorkSpaceId() 获取<p>工作空间 SerialId</p>
 * @method void setWorkSpaceId(string $WorkSpaceId) 设置<p>工作空间 SerialId</p>
 * @method array getTags() 获取<p>作业标签</p>
 * @method void setTags(array $Tags) 设置<p>作业标签</p>
 * @method string getDescription() 获取<p>作业描述</p>
 * @method void setDescription(string $Description) 设置<p>作业描述</p>
 * @method integer getOpenJobDefaultAlarm() 获取<p>开启默认告警</p>
 * @method void setOpenJobDefaultAlarm(integer $OpenJobDefaultAlarm) 设置<p>开启默认告警</p>
 * @method integer getUid() 获取<p>用户Uid</p>
 * @method void setUid(integer $Uid) 设置<p>用户Uid</p>
 * @method string getJdkVersion() 获取<p>jdk版本</p>
 * @method void setJdkVersion(string $JdkVersion) 设置<p>jdk版本</p>
 * @method integer getRunningMode() 获取<p>运行模式</p><p>枚举值：</p><ul><li>0： 流</li><li>1： 批</li><li>2： 增量</li></ul>
 * @method void setRunningMode(integer $RunningMode) 设置<p>运行模式</p><p>枚举值：</p><ul><li>0： 流</li><li>1： 批</li><li>2： 增量</li></ul>
 * @method integer getScheduleEnabled() 获取<p>增量作业开启调度</p>
 * @method void setScheduleEnabled(integer $ScheduleEnabled) 设置<p>增量作业开启调度</p>
 */
class CreateJobRequest extends AbstractModel
{
    /**
     * @var string <p>作业名称，允许输入长度小于50个字符的中文、英文、数字、-（横线）、_（下划线）、.（点），且符号必须半角字符。注意作业名不能和现有作业同名</p>
     */
    public $Name;

    /**
     * @var integer <p>作业的类型，1 表示 SQL 作业，2 表示 JAR 作业</p>
     */
    public $JobType;

    /**
     * @var integer <p>集群的类型，1 表示共享集群，2 表示独享集群</p>
     */
    public $ClusterType;

    /**
     * @var string <p>当 ClusterType=2 时，必选，用来指定该作业提交的独享集群 ID</p>
     */
    public $ClusterId;

    /**
     * @var integer <p>设置每 CU 的内存规格，单位为 GB，支持 2、4、8、16（需申请开通白名单后使用）。默认为 4，即 1 CU 对应 4 GB 的运行内存</p>
     */
    public $CuMem;

    /**
     * @var string <p>作业的备注信息，可以随意设置</p>
     */
    public $Remark;

    /**
     * @var string <p>作业名所属文件夹ID，根目录为&quot;root&quot;</p>
     */
    public $FolderId;

    /**
     * @var string <p>作业运行的Flink版本</p>
     */
    public $FlinkVersion;

    /**
     * @var string <p>工作空间 SerialId</p>
     */
    public $WorkSpaceId;

    /**
     * @var array <p>作业标签</p>
     */
    public $Tags;

    /**
     * @var string <p>作业描述</p>
     */
    public $Description;

    /**
     * @var integer <p>开启默认告警</p>
     */
    public $OpenJobDefaultAlarm;

    /**
     * @var integer <p>用户Uid</p>
     */
    public $Uid;

    /**
     * @var string <p>jdk版本</p>
     */
    public $JdkVersion;

    /**
     * @var integer <p>运行模式</p><p>枚举值：</p><ul><li>0： 流</li><li>1： 批</li><li>2： 增量</li></ul>
     */
    public $RunningMode;

    /**
     * @var integer <p>增量作业开启调度</p>
     */
    public $ScheduleEnabled;

    /**
     * @param string $Name <p>作业名称，允许输入长度小于50个字符的中文、英文、数字、-（横线）、_（下划线）、.（点），且符号必须半角字符。注意作业名不能和现有作业同名</p>
     * @param integer $JobType <p>作业的类型，1 表示 SQL 作业，2 表示 JAR 作业</p>
     * @param integer $ClusterType <p>集群的类型，1 表示共享集群，2 表示独享集群</p>
     * @param string $ClusterId <p>当 ClusterType=2 时，必选，用来指定该作业提交的独享集群 ID</p>
     * @param integer $CuMem <p>设置每 CU 的内存规格，单位为 GB，支持 2、4、8、16（需申请开通白名单后使用）。默认为 4，即 1 CU 对应 4 GB 的运行内存</p>
     * @param string $Remark <p>作业的备注信息，可以随意设置</p>
     * @param string $FolderId <p>作业名所属文件夹ID，根目录为&quot;root&quot;</p>
     * @param string $FlinkVersion <p>作业运行的Flink版本</p>
     * @param string $WorkSpaceId <p>工作空间 SerialId</p>
     * @param array $Tags <p>作业标签</p>
     * @param string $Description <p>作业描述</p>
     * @param integer $OpenJobDefaultAlarm <p>开启默认告警</p>
     * @param integer $Uid <p>用户Uid</p>
     * @param string $JdkVersion <p>jdk版本</p>
     * @param integer $RunningMode <p>运行模式</p><p>枚举值：</p><ul><li>0： 流</li><li>1： 批</li><li>2： 增量</li></ul>
     * @param integer $ScheduleEnabled <p>增量作业开启调度</p>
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

        if (array_key_exists("JobType",$param) and $param["JobType"] !== null) {
            $this->JobType = $param["JobType"];
        }

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("CuMem",$param) and $param["CuMem"] !== null) {
            $this->CuMem = $param["CuMem"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("FolderId",$param) and $param["FolderId"] !== null) {
            $this->FolderId = $param["FolderId"];
        }

        if (array_key_exists("FlinkVersion",$param) and $param["FlinkVersion"] !== null) {
            $this->FlinkVersion = $param["FlinkVersion"];
        }

        if (array_key_exists("WorkSpaceId",$param) and $param["WorkSpaceId"] !== null) {
            $this->WorkSpaceId = $param["WorkSpaceId"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("OpenJobDefaultAlarm",$param) and $param["OpenJobDefaultAlarm"] !== null) {
            $this->OpenJobDefaultAlarm = $param["OpenJobDefaultAlarm"];
        }

        if (array_key_exists("Uid",$param) and $param["Uid"] !== null) {
            $this->Uid = $param["Uid"];
        }

        if (array_key_exists("JdkVersion",$param) and $param["JdkVersion"] !== null) {
            $this->JdkVersion = $param["JdkVersion"];
        }

        if (array_key_exists("RunningMode",$param) and $param["RunningMode"] !== null) {
            $this->RunningMode = $param["RunningMode"];
        }

        if (array_key_exists("ScheduleEnabled",$param) and $param["ScheduleEnabled"] !== null) {
            $this->ScheduleEnabled = $param["ScheduleEnabled"];
        }
    }
}
