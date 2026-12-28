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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 检查步骤
 *
 * @method integer getStepNo() 获取步骤编号
 * @method void setStepNo(integer $StepNo) 设置步骤编号
 * @method string getStepId() 获取步骤Id， 如：ConnectDBCheck、VersionCheck、SrcPrivilegeCheck等，具体校验项和源目标实例相关
 * @method void setStepId(string $StepId) 设置步骤Id， 如：ConnectDBCheck、VersionCheck、SrcPrivilegeCheck等，具体校验项和源目标实例相关
 * @method string getStepName() 获取步骤名称
 * @method void setStepName(string $StepName) 设置步骤名称
 * @method string getStepStatus() 获取<p>检查步骤结果</p><p>枚举值：</p><ul><li>pass： 校验通过</li><li>failed： 校验失败</li><li>warning： 校验有告警，但仍通过</li><li>notStarted： 校验还未开始进行</li><li>blocked： 检验阻塞</li><li>error： 执行出错</li><li>skipped： 已跳过</li><li>running： 执行中</li></ul>
 * @method void setStepStatus(string $StepStatus) 设置<p>检查步骤结果</p><p>枚举值：</p><ul><li>pass： 校验通过</li><li>failed： 校验失败</li><li>warning： 校验有告警，但仍通过</li><li>notStarted： 校验还未开始进行</li><li>blocked： 检验阻塞</li><li>error： 执行出错</li><li>skipped： 已跳过</li><li>running： 执行中</li></ul>
 * @method string getStepMessage() 获取此检查步骤的错误消息
 * @method void setStepMessage(string $StepMessage) 设置此检查步骤的错误消息
 * @method array getDetailCheckItems() 获取每个检查步骤里的具体检查项
 * @method void setDetailCheckItems(array $DetailCheckItems) 设置每个检查步骤里的具体检查项
 * @method boolean getHasSkipped() 获取是否已跳过
 * @method void setHasSkipped(boolean $HasSkipped) 设置是否已跳过
 */
class CheckStep extends AbstractModel
{
    /**
     * @var integer 步骤编号
     */
    public $StepNo;

    /**
     * @var string 步骤Id， 如：ConnectDBCheck、VersionCheck、SrcPrivilegeCheck等，具体校验项和源目标实例相关
     */
    public $StepId;

    /**
     * @var string 步骤名称
     */
    public $StepName;

    /**
     * @var string <p>检查步骤结果</p><p>枚举值：</p><ul><li>pass： 校验通过</li><li>failed： 校验失败</li><li>warning： 校验有告警，但仍通过</li><li>notStarted： 校验还未开始进行</li><li>blocked： 检验阻塞</li><li>error： 执行出错</li><li>skipped： 已跳过</li><li>running： 执行中</li></ul>
     */
    public $StepStatus;

    /**
     * @var string 此检查步骤的错误消息
     */
    public $StepMessage;

    /**
     * @var array 每个检查步骤里的具体检查项
     */
    public $DetailCheckItems;

    /**
     * @var boolean 是否已跳过
     */
    public $HasSkipped;

    /**
     * @param integer $StepNo 步骤编号
     * @param string $StepId 步骤Id， 如：ConnectDBCheck、VersionCheck、SrcPrivilegeCheck等，具体校验项和源目标实例相关
     * @param string $StepName 步骤名称
     * @param string $StepStatus <p>检查步骤结果</p><p>枚举值：</p><ul><li>pass： 校验通过</li><li>failed： 校验失败</li><li>warning： 校验有告警，但仍通过</li><li>notStarted： 校验还未开始进行</li><li>blocked： 检验阻塞</li><li>error： 执行出错</li><li>skipped： 已跳过</li><li>running： 执行中</li></ul>
     * @param string $StepMessage 此检查步骤的错误消息
     * @param array $DetailCheckItems 每个检查步骤里的具体检查项
     * @param boolean $HasSkipped 是否已跳过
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
        if (array_key_exists("StepNo",$param) and $param["StepNo"] !== null) {
            $this->StepNo = $param["StepNo"];
        }

        if (array_key_exists("StepId",$param) and $param["StepId"] !== null) {
            $this->StepId = $param["StepId"];
        }

        if (array_key_exists("StepName",$param) and $param["StepName"] !== null) {
            $this->StepName = $param["StepName"];
        }

        if (array_key_exists("StepStatus",$param) and $param["StepStatus"] !== null) {
            $this->StepStatus = $param["StepStatus"];
        }

        if (array_key_exists("StepMessage",$param) and $param["StepMessage"] !== null) {
            $this->StepMessage = $param["StepMessage"];
        }

        if (array_key_exists("DetailCheckItems",$param) and $param["DetailCheckItems"] !== null) {
            $this->DetailCheckItems = [];
            foreach ($param["DetailCheckItems"] as $key => $value){
                $obj = new DetailCheckItem();
                $obj->deserialize($value);
                array_push($this->DetailCheckItems, $obj);
            }
        }

        if (array_key_exists("HasSkipped",$param) and $param["HasSkipped"] !== null) {
            $this->HasSkipped = $param["HasSkipped"];
        }
    }
}
