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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型和供应商明细
 *
 * @method string getModel() 获取<p>模型名称。</p>
 * @method void setModel(string $Model) 设置<p>模型名称。</p>
 * @method string getProvider() 获取<p>模型供应商标识；请求按所属接口要求填写，历史响应可能省略。</p>
 * @method void setProvider(string $Provider) 设置<p>模型供应商标识；请求按所属接口要求填写，历史响应可能省略。</p>
 */
class AIGWAllowedModel extends AbstractModel
{
    /**
     * @var string <p>模型名称。</p>
     */
    public $Model;

    /**
     * @var string <p>模型供应商标识；请求按所属接口要求填写，历史响应可能省略。</p>
     */
    public $Provider;

    /**
     * @param string $Model <p>模型名称。</p>
     * @param string $Provider <p>模型供应商标识；请求按所属接口要求填写，历史响应可能省略。</p>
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Provider",$param) and $param["Provider"] !== null) {
            $this->Provider = $param["Provider"];
        }
    }
}
