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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 会话统计维度定义。
 *
 * @method string getDimension() 获取<p>维度名称，目前仅支持：SqlTag。</p>
 * @method void setDimension(string $Dimension) 设置<p>维度名称，目前仅支持：SqlTag。</p>
 * @method array getData() 获取<p>SQL 标签过滤与统计信息。示例：[&quot;p=position&quot;,&quot;c=idCard&quot;]。</p>
 * @method void setData(array $Data) 设置<p>SQL 标签过滤与统计信息。示例：[&quot;p=position&quot;,&quot;c=idCard&quot;]。</p>
 */
class StatDimension extends AbstractModel
{
    /**
     * @var string <p>维度名称，目前仅支持：SqlTag。</p>
     */
    public $Dimension;

    /**
     * @var array <p>SQL 标签过滤与统计信息。示例：[&quot;p=position&quot;,&quot;c=idCard&quot;]。</p>
     */
    public $Data;

    /**
     * @param string $Dimension <p>维度名称，目前仅支持：SqlTag。</p>
     * @param array $Data <p>SQL 标签过滤与统计信息。示例：[&quot;p=position&quot;,&quot;c=idCard&quot;]。</p>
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
        if (array_key_exists("Dimension",$param) and $param["Dimension"] !== null) {
            $this->Dimension = $param["Dimension"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = $param["Data"];
        }
    }
}
