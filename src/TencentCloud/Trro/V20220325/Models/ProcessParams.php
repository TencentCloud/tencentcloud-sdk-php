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
namespace TencentCloud\Trro\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 标注处理参数
 *
 * @method string getMode() 获取<p>标注处理模式，预留字段</p>
 * @method void setMode(string $Mode) 设置<p>标注处理模式，预留字段</p>
 * @method string getEdition() 获取<p>标注档位</p>
 * @method void setEdition(string $Edition) 设置<p>标注档位</p>
 * @method array getOutputList() 获取<p>产出类型清单，取值由标注模式定义</p>
 * @method void setOutputList(array $OutputList) 设置<p>产出类型清单，取值由标注模式定义</p>
 * @method string getExtraParams() 获取<p>通用扩展参数，json格式字符串</p>
 * @method void setExtraParams(string $ExtraParams) 设置<p>通用扩展参数，json格式字符串</p>
 */
class ProcessParams extends AbstractModel
{
    /**
     * @var string <p>标注处理模式，预留字段</p>
     */
    public $Mode;

    /**
     * @var string <p>标注档位</p>
     */
    public $Edition;

    /**
     * @var array <p>产出类型清单，取值由标注模式定义</p>
     */
    public $OutputList;

    /**
     * @var string <p>通用扩展参数，json格式字符串</p>
     */
    public $ExtraParams;

    /**
     * @param string $Mode <p>标注处理模式，预留字段</p>
     * @param string $Edition <p>标注档位</p>
     * @param array $OutputList <p>产出类型清单，取值由标注模式定义</p>
     * @param string $ExtraParams <p>通用扩展参数，json格式字符串</p>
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Edition",$param) and $param["Edition"] !== null) {
            $this->Edition = $param["Edition"];
        }

        if (array_key_exists("OutputList",$param) and $param["OutputList"] !== null) {
            $this->OutputList = $param["OutputList"];
        }

        if (array_key_exists("ExtraParams",$param) and $param["ExtraParams"] !== null) {
            $this->ExtraParams = $param["ExtraParams"];
        }
    }
}
