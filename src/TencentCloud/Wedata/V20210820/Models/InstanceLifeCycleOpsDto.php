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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实例生命周期详情
 *
 * @method string getTaskId() 获取<p>任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置<p>任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTaskName() 获取<p>任务名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskName(string $TaskName) 设置<p>任务名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCurRunDate() 获取<p>数据时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCurRunDate(string $CurRunDate) 设置<p>数据时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getLifeRound() 获取<p>实例生命次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLifeRound(integer $LifeRound) 设置<p>实例生命次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRunType() 获取<p>运行类型 重跑/补录/周期/非周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunType(string $RunType) 设置<p>运行类型 重跑/补录/周期/非周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTries() 获取<p>重跑次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTries(integer $Tries) 设置<p>重跑次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getInstanceLifeDetailDtoList() 获取<p>实例生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceLifeDetailDtoList(array $InstanceLifeDetailDtoList) 设置<p>实例生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRunnerState() 获取<p>Runner运行状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunnerState(string $RunnerState) 设置<p>Runner运行状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getErrorDesc() 获取<p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorDesc(string $ErrorDesc) 设置<p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getErrorCodeLevel() 获取<p>错误告警级别</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorCodeLevel(string $ErrorCodeLevel) 设置<p>错误告警级别</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method InstanceLogInfo getInstanceLogListOpsDto() 获取<p>实例日志简略信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceLogListOpsDto(InstanceLogInfo $InstanceLogListOpsDto) 设置<p>实例日志简略信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceState() 获取<p>实例状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceState(string $InstanceState) 设置<p>实例状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getScheduleRunType() 获取<p>调度运行方式, 0: 周期调度, 1: 空跑调度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScheduleRunType(integer $ScheduleRunType) 设置<p>调度运行方式, 0: 周期调度, 1: 空跑调度</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getExecutionJobId() 获取<p>统一执行平台，下发执行Id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExecutionJobId(string $ExecutionJobId) 设置<p>统一执行平台，下发执行Id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getInstanceRunType() 获取<p>实例运行类型: 0: 普通运行, 1: 空跑运行</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceRunType(integer $InstanceRunType) 设置<p>实例运行类型: 0: 普通运行, 1: 空跑运行</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalLifeRound() 获取<p>实例当前总生命周期数</p>
 * @method void setTotalLifeRound(integer $TotalLifeRound) 设置<p>实例当前总生命周期数</p>
 * @method TaskTypeOpsDto getTaskType() 获取<p>任务类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskType(TaskTypeOpsDto $TaskType) 设置<p>任务类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceGroup() 获取<p>资源组id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceGroup(string $ResourceGroup) 设置<p>资源组id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getServerlessResourceSpec() 获取<p>Serverless 资源规格（CU）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServerlessResourceSpec(string $ServerlessResourceSpec) 设置<p>Serverless 资源规格（CU）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getServerlessImageId() 获取<p>Serverless 镜像 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServerlessImageId(string $ServerlessImageId) 设置<p>Serverless 镜像 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getServerlessImageName() 获取<p>Serverless 镜像名称，按镜像 ID 查询执行平台最新值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServerlessImageName(string $ServerlessImageName) 设置<p>Serverless 镜像名称，按镜像 ID 查询执行平台最新值</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class InstanceLifeCycleOpsDto extends AbstractModel
{
    /**
     * @var string <p>任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var string <p>任务名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskName;

    /**
     * @var string <p>数据时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CurRunDate;

    /**
     * @var integer <p>实例生命次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LifeRound;

    /**
     * @var string <p>运行类型 重跑/补录/周期/非周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RunType;

    /**
     * @var integer <p>重跑次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Tries;

    /**
     * @var array <p>实例生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceLifeDetailDtoList;

    /**
     * @var string <p>Runner运行状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RunnerState;

    /**
     * @var string <p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorDesc;

    /**
     * @var string <p>错误告警级别</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorCodeLevel;

    /**
     * @var InstanceLogInfo <p>实例日志简略信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceLogListOpsDto;

    /**
     * @var string <p>实例状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceState;

    /**
     * @var integer <p>调度运行方式, 0: 周期调度, 1: 空跑调度</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ScheduleRunType;

    /**
     * @var string <p>统一执行平台，下发执行Id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExecutionJobId;

    /**
     * @var integer <p>实例运行类型: 0: 普通运行, 1: 空跑运行</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceRunType;

    /**
     * @var integer <p>实例当前总生命周期数</p>
     */
    public $TotalLifeRound;

    /**
     * @var TaskTypeOpsDto <p>任务类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskType;

    /**
     * @var string <p>资源组id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceGroup;

    /**
     * @var string <p>Serverless 资源规格（CU）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServerlessResourceSpec;

    /**
     * @var string <p>Serverless 镜像 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServerlessImageId;

    /**
     * @var string <p>Serverless 镜像名称，按镜像 ID 查询执行平台最新值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServerlessImageName;

    /**
     * @param string $TaskId <p>任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TaskName <p>任务名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CurRunDate <p>数据时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $LifeRound <p>实例生命次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RunType <p>运行类型 重跑/补录/周期/非周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Tries <p>重跑次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $InstanceLifeDetailDtoList <p>实例生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RunnerState <p>Runner运行状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ErrorDesc <p>错误码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ErrorCodeLevel <p>错误告警级别</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param InstanceLogInfo $InstanceLogListOpsDto <p>实例日志简略信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceState <p>实例状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ScheduleRunType <p>调度运行方式, 0: 周期调度, 1: 空跑调度</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ExecutionJobId <p>统一执行平台，下发执行Id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $InstanceRunType <p>实例运行类型: 0: 普通运行, 1: 空跑运行</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalLifeRound <p>实例当前总生命周期数</p>
     * @param TaskTypeOpsDto $TaskType <p>任务类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceGroup <p>资源组id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ServerlessResourceSpec <p>Serverless 资源规格（CU）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ServerlessImageId <p>Serverless 镜像 ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ServerlessImageName <p>Serverless 镜像名称，按镜像 ID 查询执行平台最新值</p>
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("CurRunDate",$param) and $param["CurRunDate"] !== null) {
            $this->CurRunDate = $param["CurRunDate"];
        }

        if (array_key_exists("LifeRound",$param) and $param["LifeRound"] !== null) {
            $this->LifeRound = $param["LifeRound"];
        }

        if (array_key_exists("RunType",$param) and $param["RunType"] !== null) {
            $this->RunType = $param["RunType"];
        }

        if (array_key_exists("Tries",$param) and $param["Tries"] !== null) {
            $this->Tries = $param["Tries"];
        }

        if (array_key_exists("InstanceLifeDetailDtoList",$param) and $param["InstanceLifeDetailDtoList"] !== null) {
            $this->InstanceLifeDetailDtoList = [];
            foreach ($param["InstanceLifeDetailDtoList"] as $key => $value){
                $obj = new InstanceLifeDetailDto();
                $obj->deserialize($value);
                array_push($this->InstanceLifeDetailDtoList, $obj);
            }
        }

        if (array_key_exists("RunnerState",$param) and $param["RunnerState"] !== null) {
            $this->RunnerState = $param["RunnerState"];
        }

        if (array_key_exists("ErrorDesc",$param) and $param["ErrorDesc"] !== null) {
            $this->ErrorDesc = $param["ErrorDesc"];
        }

        if (array_key_exists("ErrorCodeLevel",$param) and $param["ErrorCodeLevel"] !== null) {
            $this->ErrorCodeLevel = $param["ErrorCodeLevel"];
        }

        if (array_key_exists("InstanceLogListOpsDto",$param) and $param["InstanceLogListOpsDto"] !== null) {
            $this->InstanceLogListOpsDto = new InstanceLogInfo();
            $this->InstanceLogListOpsDto->deserialize($param["InstanceLogListOpsDto"]);
        }

        if (array_key_exists("InstanceState",$param) and $param["InstanceState"] !== null) {
            $this->InstanceState = $param["InstanceState"];
        }

        if (array_key_exists("ScheduleRunType",$param) and $param["ScheduleRunType"] !== null) {
            $this->ScheduleRunType = $param["ScheduleRunType"];
        }

        if (array_key_exists("ExecutionJobId",$param) and $param["ExecutionJobId"] !== null) {
            $this->ExecutionJobId = $param["ExecutionJobId"];
        }

        if (array_key_exists("InstanceRunType",$param) and $param["InstanceRunType"] !== null) {
            $this->InstanceRunType = $param["InstanceRunType"];
        }

        if (array_key_exists("TotalLifeRound",$param) and $param["TotalLifeRound"] !== null) {
            $this->TotalLifeRound = $param["TotalLifeRound"];
        }

        if (array_key_exists("TaskType",$param) and $param["TaskType"] !== null) {
            $this->TaskType = new TaskTypeOpsDto();
            $this->TaskType->deserialize($param["TaskType"]);
        }

        if (array_key_exists("ResourceGroup",$param) and $param["ResourceGroup"] !== null) {
            $this->ResourceGroup = $param["ResourceGroup"];
        }

        if (array_key_exists("ServerlessResourceSpec",$param) and $param["ServerlessResourceSpec"] !== null) {
            $this->ServerlessResourceSpec = $param["ServerlessResourceSpec"];
        }

        if (array_key_exists("ServerlessImageId",$param) and $param["ServerlessImageId"] !== null) {
            $this->ServerlessImageId = $param["ServerlessImageId"];
        }

        if (array_key_exists("ServerlessImageName",$param) and $param["ServerlessImageName"] !== null) {
            $this->ServerlessImageName = $param["ServerlessImageName"];
        }
    }
}
