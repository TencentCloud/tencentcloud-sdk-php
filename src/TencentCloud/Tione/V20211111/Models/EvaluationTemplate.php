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
 * 评测模板
 *
 * @method string getEvaluationTemplateId() 获取<p>评测模板ID</p>
 * @method void setEvaluationTemplateId(string $EvaluationTemplateId) 设置<p>评测模板ID</p>
 * @method string getCategory() 获取<p>类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)</p>
 * @method void setCategory(string $Category) 设置<p>类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)</p>
 * @method string getName() 获取<p>评测模板名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头</p>
 * @method void setName(string $Name) 设置<p>评测模板名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头</p>
 * @method array getEvaluationSetReferenceList() 获取<p>【入参】评测模板对评测集的引用，以及独立出来可修改的部分</p>
 * @method void setEvaluationSetReferenceList(array $EvaluationSetReferenceList) 设置<p>【入参】评测模板对评测集的引用，以及独立出来可修改的部分</p>
 * @method array getEvaluationSetList() 获取<p>【出参】评测项列表</p>
 * @method void setEvaluationSetList(array $EvaluationSetList) 设置<p>【出参】评测项列表</p>
 * @method UserBriefInfo getCreator() 获取<p>创建者信息</p>
 * @method void setCreator(UserBriefInfo $Creator) 设置<p>创建者信息</p>
 * @method array getAdministratorList() 获取<p>负责人列表</p>
 * @method void setAdministratorList(array $AdministratorList) 设置<p>负责人列表</p>
 * @method string getDescription() 获取<p>备注，最大长度512</p>
 * @method void setDescription(string $Description) 设置<p>备注，最大长度512</p>
 * @method string getUpdateTime() 获取<p>更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>更新时间</p>
 * @method integer getRepetition() 获取<p>重复运行次数</p>
 * @method void setRepetition(integer $Repetition) 设置<p>重复运行次数</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method array getPerformanceEvaluationConfigList() 获取<p>评测配置</p>
 * @method void setPerformanceEvaluationConfigList(array $PerformanceEvaluationConfigList) 设置<p>评测配置</p>
 * @method EvaluationResource getJobResource() 获取<p>评测使用资源</p>
 * @method void setJobResource(EvaluationResource $JobResource) 设置<p>评测使用资源</p>
 */
class EvaluationTemplate extends AbstractModel
{
    /**
     * @var string <p>评测模板ID</p>
     */
    public $EvaluationTemplateId;

    /**
     * @var string <p>类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)</p>
     */
    public $Category;

    /**
     * @var string <p>评测模板名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头</p>
     */
    public $Name;

    /**
     * @var array <p>【入参】评测模板对评测集的引用，以及独立出来可修改的部分</p>
     */
    public $EvaluationSetReferenceList;

    /**
     * @var array <p>【出参】评测项列表</p>
     */
    public $EvaluationSetList;

    /**
     * @var UserBriefInfo <p>创建者信息</p>
     */
    public $Creator;

    /**
     * @var array <p>负责人列表</p>
     */
    public $AdministratorList;

    /**
     * @var string <p>备注，最大长度512</p>
     */
    public $Description;

    /**
     * @var string <p>更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>重复运行次数</p>
     */
    public $Repetition;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var array <p>评测配置</p>
     */
    public $PerformanceEvaluationConfigList;

    /**
     * @var EvaluationResource <p>评测使用资源</p>
     */
    public $JobResource;

    /**
     * @param string $EvaluationTemplateId <p>评测模板ID</p>
     * @param string $Category <p>类型：CAPABILITY(功能)、EFFICIENCY(性能)、QUALITY(效果)</p>
     * @param string $Name <p>评测模板名称，不超过60个字符，仅支持中英文、数字、下划线、短横、英文句号和空格，只能以中英文、数字开头</p>
     * @param array $EvaluationSetReferenceList <p>【入参】评测模板对评测集的引用，以及独立出来可修改的部分</p>
     * @param array $EvaluationSetList <p>【出参】评测项列表</p>
     * @param UserBriefInfo $Creator <p>创建者信息</p>
     * @param array $AdministratorList <p>负责人列表</p>
     * @param string $Description <p>备注，最大长度512</p>
     * @param string $UpdateTime <p>更新时间</p>
     * @param integer $Repetition <p>重复运行次数</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param array $PerformanceEvaluationConfigList <p>评测配置</p>
     * @param EvaluationResource $JobResource <p>评测使用资源</p>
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
        if (array_key_exists("EvaluationTemplateId",$param) and $param["EvaluationTemplateId"] !== null) {
            $this->EvaluationTemplateId = $param["EvaluationTemplateId"];
        }

        if (array_key_exists("Category",$param) and $param["Category"] !== null) {
            $this->Category = $param["Category"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("EvaluationSetReferenceList",$param) and $param["EvaluationSetReferenceList"] !== null) {
            $this->EvaluationSetReferenceList = [];
            foreach ($param["EvaluationSetReferenceList"] as $key => $value){
                $obj = new EvaluationSetReference();
                $obj->deserialize($value);
                array_push($this->EvaluationSetReferenceList, $obj);
            }
        }

        if (array_key_exists("EvaluationSetList",$param) and $param["EvaluationSetList"] !== null) {
            $this->EvaluationSetList = [];
            foreach ($param["EvaluationSetList"] as $key => $value){
                $obj = new EvaluationSet();
                $obj->deserialize($value);
                array_push($this->EvaluationSetList, $obj);
            }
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

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Repetition",$param) and $param["Repetition"] !== null) {
            $this->Repetition = $param["Repetition"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("PerformanceEvaluationConfigList",$param) and $param["PerformanceEvaluationConfigList"] !== null) {
            $this->PerformanceEvaluationConfigList = [];
            foreach ($param["PerformanceEvaluationConfigList"] as $key => $value){
                $obj = new PerformanceEvaluationConfig();
                $obj->deserialize($value);
                array_push($this->PerformanceEvaluationConfigList, $obj);
            }
        }

        if (array_key_exists("JobResource",$param) and $param["JobResource"] !== null) {
            $this->JobResource = new EvaluationResource();
            $this->JobResource->deserialize($param["JobResource"]);
        }
    }
}
