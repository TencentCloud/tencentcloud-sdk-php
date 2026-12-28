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
 * 错误信息及告警信息对象
 *
 * @method string getMessage() 获取<p>提示信息</p>
 * @method void setMessage(string $Message) 设置<p>提示信息</p>
 * @method string getSolution() 获取<p>解决方案</p>
 * @method void setSolution(string $Solution) 设置<p>解决方案</p>
 * @method string getHelpDoc() 获取<p>文档提示</p>
 * @method void setHelpDoc(string $HelpDoc) 设置<p>文档提示</p>
 * @method integer getCheckItemId() 获取<p>检查项 ID</p>
 * @method void setCheckItemId(integer $CheckItemId) 设置<p>检查项 ID</p>
 * @method string getCheckItemName() 获取<p>检查项名称</p>
 * @method void setCheckItemName(string $CheckItemName) 设置<p>检查项名称</p>
 * @method string getCheckItemType() 获取<p>conductor 检查类型</p>
 * @method void setCheckItemType(string $CheckItemType) 设置<p>conductor 检查类型</p>
 * @method string getStatus() 获取<p>检查项状态</p>
 * @method void setStatus(string $Status) 设置<p>检查项状态</p>
 * @method boolean getSkippable() 获取<p>是否允许跳过</p>
 * @method void setSkippable(boolean $Skippable) 设置<p>是否允许跳过</p>
 */
class ProcessStepTip extends AbstractModel
{
    /**
     * @var string <p>提示信息</p>
     */
    public $Message;

    /**
     * @var string <p>解决方案</p>
     */
    public $Solution;

    /**
     * @var string <p>文档提示</p>
     */
    public $HelpDoc;

    /**
     * @var integer <p>检查项 ID</p>
     */
    public $CheckItemId;

    /**
     * @var string <p>检查项名称</p>
     */
    public $CheckItemName;

    /**
     * @var string <p>conductor 检查类型</p>
     */
    public $CheckItemType;

    /**
     * @var string <p>检查项状态</p>
     */
    public $Status;

    /**
     * @var boolean <p>是否允许跳过</p>
     */
    public $Skippable;

    /**
     * @param string $Message <p>提示信息</p>
     * @param string $Solution <p>解决方案</p>
     * @param string $HelpDoc <p>文档提示</p>
     * @param integer $CheckItemId <p>检查项 ID</p>
     * @param string $CheckItemName <p>检查项名称</p>
     * @param string $CheckItemType <p>conductor 检查类型</p>
     * @param string $Status <p>检查项状态</p>
     * @param boolean $Skippable <p>是否允许跳过</p>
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
        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("Solution",$param) and $param["Solution"] !== null) {
            $this->Solution = $param["Solution"];
        }

        if (array_key_exists("HelpDoc",$param) and $param["HelpDoc"] !== null) {
            $this->HelpDoc = $param["HelpDoc"];
        }

        if (array_key_exists("CheckItemId",$param) and $param["CheckItemId"] !== null) {
            $this->CheckItemId = $param["CheckItemId"];
        }

        if (array_key_exists("CheckItemName",$param) and $param["CheckItemName"] !== null) {
            $this->CheckItemName = $param["CheckItemName"];
        }

        if (array_key_exists("CheckItemType",$param) and $param["CheckItemType"] !== null) {
            $this->CheckItemType = $param["CheckItemType"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Skippable",$param) and $param["Skippable"] !== null) {
            $this->Skippable = $param["Skippable"];
        }
    }
}
