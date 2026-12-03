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
 * 评测项
 *
 * @method string getEvaluationSetId() 获取评测集ID
 * @method void setEvaluationSetId(string $EvaluationSetId) 设置评测集ID
 * @method string getMode() 获取评测模式
 * @method void setMode(string $Mode) 设置评测模式
 * @method string getName() 获取名称
 * @method void setName(string $Name) 设置名称
 * @method SimpleCFSConfig getDataset() 获取评测集
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置评测集
 * @method UserBriefInfo getCreator() 获取创建者
 * @method void setCreator(UserBriefInfo $Creator) 设置创建者
 * @method array getAdministratorList() 获取负责人
 * @method void setAdministratorList(array $AdministratorList) 设置负责人
 * @method string getDescription() 获取备注
 * @method void setDescription(string $Description) 设置备注
 * @method array getKeywordList() 获取评测集标签
 * @method void setKeywordList(array $KeywordList) 设置评测集标签
 * @method string getUpdateTime() 获取更新时间
 * @method void setUpdateTime(string $UpdateTime) 设置更新时间
 * @method string getCreateTime() 获取创建时间
 * @method void setCreateTime(string $CreateTime) 设置创建时间
 * @method string getSource() 获取来源
 * @method void setSource(string $Source) 设置来源
 * @method string getResourceRemark() 获取资源说明，示例：推荐 CPU 4核、内存 8G
 * @method void setResourceRemark(string $ResourceRemark) 设置资源说明，示例：推荐 CPU 4核、内存 8G
 * @method string getCategory() 获取类型
 * @method void setCategory(string $Category) 设置类型
 * @method array getPerformanceEvaluationMetricNameList() 获取用于记录性能评测的评测项中用户关注的指标
 * @method void setPerformanceEvaluationMetricNameList(array $PerformanceEvaluationMetricNameList) 设置用于记录性能评测的评测项中用户关注的指标
 * @method string getDatasetStatus() 获取数据集就绪状态；CLS 日志数据回放评测项创建后，日志数据在后台异步拉取，本字段反映拉取进度 "PULLING": 数据集拉取中（尚未就绪） "READY":   数据集已就绪 "FAILED":  数据集拉取失败
 * @method void setDatasetStatus(string $DatasetStatus) 设置数据集就绪状态；CLS 日志数据回放评测项创建后，日志数据在后台异步拉取，本字段反映拉取进度 "PULLING": 数据集拉取中（尚未就绪） "READY":   数据集已就绪 "FAILED":  数据集拉取失败
 * @method string getDatasetFailureReason() 获取DatasetStatus 为 `FAILED` 时的失败原因
 * @method void setDatasetFailureReason(string $DatasetFailureReason) 设置DatasetStatus 为 `FAILED` 时的失败原因
 */
class EvaluationSet extends AbstractModel
{
    /**
     * @var string 评测集ID
     */
    public $EvaluationSetId;

    /**
     * @var string 评测模式
     */
    public $Mode;

    /**
     * @var string 名称
     */
    public $Name;

    /**
     * @var SimpleCFSConfig 评测集
     */
    public $Dataset;

    /**
     * @var UserBriefInfo 创建者
     */
    public $Creator;

    /**
     * @var array 负责人
     */
    public $AdministratorList;

    /**
     * @var string 备注
     */
    public $Description;

    /**
     * @var array 评测集标签
     */
    public $KeywordList;

    /**
     * @var string 更新时间
     */
    public $UpdateTime;

    /**
     * @var string 创建时间
     */
    public $CreateTime;

    /**
     * @var string 来源
     */
    public $Source;

    /**
     * @var string 资源说明，示例：推荐 CPU 4核、内存 8G
     */
    public $ResourceRemark;

    /**
     * @var string 类型
     */
    public $Category;

    /**
     * @var array 用于记录性能评测的评测项中用户关注的指标
     */
    public $PerformanceEvaluationMetricNameList;

    /**
     * @var string 数据集就绪状态；CLS 日志数据回放评测项创建后，日志数据在后台异步拉取，本字段反映拉取进度 "PULLING": 数据集拉取中（尚未就绪） "READY":   数据集已就绪 "FAILED":  数据集拉取失败
     */
    public $DatasetStatus;

    /**
     * @var string DatasetStatus 为 `FAILED` 时的失败原因
     */
    public $DatasetFailureReason;

    /**
     * @param string $EvaluationSetId 评测集ID
     * @param string $Mode 评测模式
     * @param string $Name 名称
     * @param SimpleCFSConfig $Dataset 评测集
     * @param UserBriefInfo $Creator 创建者
     * @param array $AdministratorList 负责人
     * @param string $Description 备注
     * @param array $KeywordList 评测集标签
     * @param string $UpdateTime 更新时间
     * @param string $CreateTime 创建时间
     * @param string $Source 来源
     * @param string $ResourceRemark 资源说明，示例：推荐 CPU 4核、内存 8G
     * @param string $Category 类型
     * @param array $PerformanceEvaluationMetricNameList 用于记录性能评测的评测项中用户关注的指标
     * @param string $DatasetStatus 数据集就绪状态；CLS 日志数据回放评测项创建后，日志数据在后台异步拉取，本字段反映拉取进度 "PULLING": 数据集拉取中（尚未就绪） "READY":   数据集已就绪 "FAILED":  数据集拉取失败
     * @param string $DatasetFailureReason DatasetStatus 为 `FAILED` 时的失败原因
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
        if (array_key_exists("EvaluationSetId",$param) and $param["EvaluationSetId"] !== null) {
            $this->EvaluationSetId = $param["EvaluationSetId"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }

        if (array_key_exists("Creator",$param) and $param["Creator"] !== null) {
            $this->Creator = new UserBriefInfo();
            $this->Creator->deserialize($param["Creator"]);
        }

        if (array_key_exists("AdministratorList",$param) and $param["AdministratorList"] !== null) {
            $this->AdministratorList = [];
            foreach ($param["AdministratorList"] as $key => $value){
                $obj = new UserBriefInfo();
                $obj->deserialize($value);
                array_push($this->AdministratorList, $obj);
            }
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("KeywordList",$param) and $param["KeywordList"] !== null) {
            $this->KeywordList = $param["KeywordList"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Source",$param) and $param["Source"] !== null) {
            $this->Source = $param["Source"];
        }

        if (array_key_exists("ResourceRemark",$param) and $param["ResourceRemark"] !== null) {
            $this->ResourceRemark = $param["ResourceRemark"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("PerformanceEvaluationMetricNameList",$param) and $param["PerformanceEvaluationMetricNameList"] !== null) {
            $this->PerformanceEvaluationMetricNameList = [];
            foreach ($param["PerformanceEvaluationMetricNameList"] as $key => $value){
                $obj = new MetricIntro();
                $obj->deserialize($value);
                array_push($this->PerformanceEvaluationMetricNameList, $obj);
            }
        }

        if (array_key_exists("DatasetStatus",$param) and $param["DatasetStatus"] !== null) {
            $this->DatasetStatus = $param["DatasetStatus"];
        }

        if (array_key_exists("DatasetFailureReason",$param) and $param["DatasetFailureReason"] !== null) {
            $this->DatasetFailureReason = $param["DatasetFailureReason"];
        }
    }
}
