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
namespace TencentCloud\Vod\V20180717\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 图片处理配置。
 *
 * @method integer getDefinition() 获取<p>图片异步处理模板ID。</p>
 * @method void setDefinition(integer $Definition) 设置<p>图片异步处理模板ID。</p>
 * @method ProcessImageAsyncInputExtendedParameter getExtendedParameter() 获取<p>图片异步处理扩展参数。</p>
 * @method void setExtendedParameter(ProcessImageAsyncInputExtendedParameter $ExtendedParameter) 设置<p>图片异步处理扩展参数。</p>
 */
class ProcessImageAsyncTaskInput extends AbstractModel
{
    /**
     * @var integer <p>图片异步处理模板ID。</p>
     */
    public $Definition;

    /**
     * @var ProcessImageAsyncInputExtendedParameter <p>图片异步处理扩展参数。</p>
     */
    public $ExtendedParameter;

    /**
     * @param integer $Definition <p>图片异步处理模板ID。</p>
     * @param ProcessImageAsyncInputExtendedParameter $ExtendedParameter <p>图片异步处理扩展参数。</p>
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
        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }

        if (array_key_exists("ExtendedParameter",$param) and $param["ExtendedParameter"] !== null) {
            $this->ExtendedParameter = new ProcessImageAsyncInputExtendedParameter();
            $this->ExtendedParameter->deserialize($param["ExtendedParameter"]);
        }
    }
}
