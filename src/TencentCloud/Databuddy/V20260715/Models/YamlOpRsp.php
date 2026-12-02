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
 * YAML操作响应
 *
 * @method boolean getSuccess() 获取<p>成功</p>
 * @method void setSuccess(boolean $Success) 设置<p>成功</p>
 * @method string getMessage() 获取<p>消息</p>
 * @method void setMessage(string $Message) 设置<p>消息</p>
 * @method YamlSummary getSummary() 获取<p>汇总</p>
 * @method void setSummary(YamlSummary $Summary) 设置<p>汇总</p>
 * @method YamlDetail getModel() 获取<p>模型</p>
 * @method void setModel(YamlDetail $Model) 设置<p>模型</p>
 * @method array getDimensions() 获取<p>维度</p>
 * @method void setDimensions(array $Dimensions) 设置<p>维度</p>
 * @method array getMetrics() 获取<p>指标</p>
 * @method void setMetrics(array $Metrics) 设置<p>指标</p>
 * @method array getModels() 获取<p>模型操作结果列表（YAML 用 models 数组写法时回填；YAML 用 model 单数写法时该字段为空，请读 Model）。model 与 models 在同一 YAML 内互斥；多 models 允许同时携带 metrics（通过 model_ref 归属）/ dimensions（与 model 解耦）</p>
 * @method void setModels(array $Models) 设置<p>模型操作结果列表（YAML 用 models 数组写法时回填；YAML 用 model 单数写法时该字段为空，请读 Model）。model 与 models 在同一 YAML 内互斥；多 models 允许同时携带 metrics（通过 model_ref 归属）/ dimensions（与 model 解耦）</p>
 * @method array getEntities() 获取<p>实体操作结果列表（YAML 用 entities 数组写法时回填；YAML 用 entity 单数写法时该字段为空）。entity 与 entities 在同一 YAML 内互斥，不会同时出现</p>
 * @method void setEntities(array $Entities) 设置<p>实体操作结果列表（YAML 用 entities 数组写法时回填；YAML 用 entity 单数写法时该字段为空）。entity 与 entities 在同一 YAML 内互斥，不会同时出现</p>
 * @method string getTaskId() 获取<p>异步任务ID(Async=true时返回,同步为0)</p>
 * @method void setTaskId(string $TaskId) 设置<p>异步任务ID(Async=true时返回,同步为0)</p>
 * @method string getTaskStatus() 获取<p>任务状态 PENDING/RUNNING/SUCCESS/FAILED</p>
 * @method void setTaskStatus(string $TaskStatus) 设置<p>任务状态 PENDING/RUNNING/SUCCESS/FAILED</p>
 * @method string getErrorMessage() 获取<p>错误摘要(仅FAILED时非空)</p>
 * @method void setErrorMessage(string $ErrorMessage) 设置<p>错误摘要(仅FAILED时非空)</p>
 * @method array getSkippedOfflineItems() 获取<p>Force级联下线时因无权限等原因被跳过下线的对象明细（design §3.6）。整体仍Success，这些对象未下线并在此逐项列出（含可读Reason）。同步/预算内异步等价响应均回填此字段。</p>
 * @method void setSkippedOfflineItems(array $SkippedOfflineItems) 设置<p>Force级联下线时因无权限等原因被跳过下线的对象明细（design §3.6）。整体仍Success，这些对象未下线并在此逐项列出（含可读Reason）。同步/预算内异步等价响应均回填此字段。</p>
 */
class YamlOpRsp extends AbstractModel
{
    /**
     * @var boolean <p>成功</p>
     */
    public $Success;

    /**
     * @var string <p>消息</p>
     */
    public $Message;

    /**
     * @var YamlSummary <p>汇总</p>
     */
    public $Summary;

    /**
     * @var YamlDetail <p>模型</p>
     */
    public $Model;

    /**
     * @var array <p>维度</p>
     */
    public $Dimensions;

    /**
     * @var array <p>指标</p>
     */
    public $Metrics;

    /**
     * @var array <p>模型操作结果列表（YAML 用 models 数组写法时回填；YAML 用 model 单数写法时该字段为空，请读 Model）。model 与 models 在同一 YAML 内互斥；多 models 允许同时携带 metrics（通过 model_ref 归属）/ dimensions（与 model 解耦）</p>
     */
    public $Models;

    /**
     * @var array <p>实体操作结果列表（YAML 用 entities 数组写法时回填；YAML 用 entity 单数写法时该字段为空）。entity 与 entities 在同一 YAML 内互斥，不会同时出现</p>
     */
    public $Entities;

    /**
     * @var string <p>异步任务ID(Async=true时返回,同步为0)</p>
     */
    public $TaskId;

    /**
     * @var string <p>任务状态 PENDING/RUNNING/SUCCESS/FAILED</p>
     */
    public $TaskStatus;

    /**
     * @var string <p>错误摘要(仅FAILED时非空)</p>
     */
    public $ErrorMessage;

    /**
     * @var array <p>Force级联下线时因无权限等原因被跳过下线的对象明细（design §3.6）。整体仍Success，这些对象未下线并在此逐项列出（含可读Reason）。同步/预算内异步等价响应均回填此字段。</p>
     */
    public $SkippedOfflineItems;

    /**
     * @param boolean $Success <p>成功</p>
     * @param string $Message <p>消息</p>
     * @param YamlSummary $Summary <p>汇总</p>
     * @param YamlDetail $Model <p>模型</p>
     * @param array $Dimensions <p>维度</p>
     * @param array $Metrics <p>指标</p>
     * @param array $Models <p>模型操作结果列表（YAML 用 models 数组写法时回填；YAML 用 model 单数写法时该字段为空，请读 Model）。model 与 models 在同一 YAML 内互斥；多 models 允许同时携带 metrics（通过 model_ref 归属）/ dimensions（与 model 解耦）</p>
     * @param array $Entities <p>实体操作结果列表（YAML 用 entities 数组写法时回填；YAML 用 entity 单数写法时该字段为空）。entity 与 entities 在同一 YAML 内互斥，不会同时出现</p>
     * @param string $TaskId <p>异步任务ID(Async=true时返回,同步为0)</p>
     * @param string $TaskStatus <p>任务状态 PENDING/RUNNING/SUCCESS/FAILED</p>
     * @param string $ErrorMessage <p>错误摘要(仅FAILED时非空)</p>
     * @param array $SkippedOfflineItems <p>Force级联下线时因无权限等原因被跳过下线的对象明细（design §3.6）。整体仍Success，这些对象未下线并在此逐项列出（含可读Reason）。同步/预算内异步等价响应均回填此字段。</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Summary",$param) and $param["Summary"] !== null) {
            $this->Summary = new YamlSummary();
            $this->Summary->deserialize($param["Summary"]);
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new YamlDetail();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("Dimensions",$param) and $param["Dimensions"] !== null) {
            $this->Dimensions = [];
            foreach ($param["Dimensions"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Dimensions, $obj);
            }
        }

        if (array_key_exists("Metrics",$param) and $param["Metrics"] !== null) {
            $this->Metrics = [];
            foreach ($param["Metrics"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Metrics, $obj);
            }
        }

        if (array_key_exists("Models",$param) and $param["Models"] !== null) {
            $this->Models = [];
            foreach ($param["Models"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Models, $obj);
            }
        }

        if (array_key_exists("Entities",$param) and $param["Entities"] !== null) {
            $this->Entities = [];
            foreach ($param["Entities"] as $key => $value){
                $obj = new YamlDetail();
                $obj->deserialize($value);
                array_push($this->Entities, $obj);
            }
        }

        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskStatus",$param) and $param["TaskStatus"] !== null) {
            $this->TaskStatus = $param["TaskStatus"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("SkippedOfflineItems",$param) and $param["SkippedOfflineItems"] !== null) {
            $this->SkippedOfflineItems = [];
            foreach ($param["SkippedOfflineItems"] as $key => $value){
                $obj = new SemanticSkippedOfflineItem();
                $obj->deserialize($value);
                array_push($this->SkippedOfflineItems, $obj);
            }
        }
    }
}
