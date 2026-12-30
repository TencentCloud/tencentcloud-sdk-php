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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI 优化器任务数据
 *
 * @method string getTemplateID() 获取<p>模板id</p>
 * @method void setTemplateID(string $TemplateID) 设置<p>模板id</p>
 * @method string getTemplateId() 获取<p>模板id</p>
 * @method void setTemplateId(string $TemplateId) 设置<p>模板id</p>
 */
class AIOptimizerTaskData extends AbstractModel
{
    /**
     * @var string <p>模板id</p>
     * @deprecated
     */
    public $TemplateID;

    /**
     * @var string <p>模板id</p>
     */
    public $TemplateId;

    /**
     * @param string $TemplateID <p>模板id</p>
     * @param string $TemplateId <p>模板id</p>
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
        if (array_key_exists("TemplateID",$param) and $param["TemplateID"] !== null) {
            $this->TemplateID = $param["TemplateID"];
        }

        if (array_key_exists("TemplateId",$param) and $param["TemplateId"] !== null) {
            $this->TemplateId = $param["TemplateId"];
        }
    }
}
