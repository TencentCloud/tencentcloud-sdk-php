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
 * 任务步骤信息
 *
 * @method string getStatus() 获取<p>步骤的状态， 包括：notStarted(未开始)、running(运行中)、success(成功)、failed(失败)等</p>
 * @method void setStatus(string $Status) 设置<p>步骤的状态， 包括：notStarted(未开始)、running(运行中)、success(成功)、failed(失败)等</p>
 * @method integer getPercent() 获取<p>进度信息</p>
 * @method void setPercent(integer $Percent) 设置<p>进度信息</p>
 * @method integer getStepAll() 获取<p>总的步骤数</p>
 * @method void setStepAll(integer $StepAll) 设置<p>总的步骤数</p>
 * @method integer getStepNow() 获取<p>当前进行的步骤</p>
 * @method void setStepNow(integer $StepNow) 设置<p>当前进行的步骤</p>
 * @method string getMessage() 获取<p>当前步骤输出提示信息</p>
 * @method void setMessage(string $Message) 设置<p>当前步骤输出提示信息</p>
 * @method array getSteps() 获取<p>步骤信息</p>
 * @method void setSteps(array $Steps) 设置<p>步骤信息</p>
 */
class ProcessProgress extends AbstractModel
{
    /**
     * @var string <p>步骤的状态， 包括：notStarted(未开始)、running(运行中)、success(成功)、failed(失败)等</p>
     */
    public $Status;

    /**
     * @var integer <p>进度信息</p>
     */
    public $Percent;

    /**
     * @var integer <p>总的步骤数</p>
     */
    public $StepAll;

    /**
     * @var integer <p>当前进行的步骤</p>
     */
    public $StepNow;

    /**
     * @var string <p>当前步骤输出提示信息</p>
     */
    public $Message;

    /**
     * @var array <p>步骤信息</p>
     */
    public $Steps;

    /**
     * @param string $Status <p>步骤的状态， 包括：notStarted(未开始)、running(运行中)、success(成功)、failed(失败)等</p>
     * @param integer $Percent <p>进度信息</p>
     * @param integer $StepAll <p>总的步骤数</p>
     * @param integer $StepNow <p>当前进行的步骤</p>
     * @param string $Message <p>当前步骤输出提示信息</p>
     * @param array $Steps <p>步骤信息</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Percent",$param) and $param["Percent"] !== null) {
            $this->Percent = $param["Percent"];
        }

        if (array_key_exists("StepAll",$param) and $param["StepAll"] !== null) {
            $this->StepAll = $param["StepAll"];
        }

        if (array_key_exists("StepNow",$param) and $param["StepNow"] !== null) {
            $this->StepNow = $param["StepNow"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Steps",$param) and $param["Steps"] !== null) {
            $this->Steps = [];
            foreach ($param["Steps"] as $key => $value){
                $obj = new StepDetailInfo();
                $obj->deserialize($value);
                array_push($this->Steps, $obj);
            }
        }
    }
}
