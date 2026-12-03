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
 * DescribeEvaluationJudgeTemplateList返回参数结构体
 *
 * @method array getBuiltInTemplates() 获取内置打分模板信息
 * @method void setBuiltInTemplates(array $BuiltInTemplates) 设置内置打分模板信息
 * @method array getUserTemplates() 获取用户打分模板信息
 * @method void setUserTemplates(array $UserTemplates) 设置用户打分模板信息
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeEvaluationJudgeTemplateListResponse extends AbstractModel
{
    /**
     * @var array 内置打分模板信息
     */
    public $BuiltInTemplates;

    /**
     * @var array 用户打分模板信息
     */
    public $UserTemplates;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $BuiltInTemplates 内置打分模板信息
     * @param array $UserTemplates 用户打分模板信息
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("BuiltInTemplates",$param) and $param["BuiltInTemplates"] !== null) {
            $this->BuiltInTemplates = [];
            foreach ($param["BuiltInTemplates"] as $key => $value){
                $obj = new JudgeTemplateInfo();
                $obj->deserialize($value);
                array_push($this->BuiltInTemplates, $obj);
            }
        }

        if (array_key_exists("UserTemplates",$param) and $param["UserTemplates"] !== null) {
            $this->UserTemplates = [];
            foreach ($param["UserTemplates"] as $key => $value){
                $obj = new JudgeTemplateInfo();
                $obj->deserialize($value);
                array_push($this->UserTemplates, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
