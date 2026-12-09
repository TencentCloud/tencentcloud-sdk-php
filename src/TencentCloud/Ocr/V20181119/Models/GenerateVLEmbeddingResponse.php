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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GenerateVLEmbedding返回参数结构体
 *
 * @method array getData() 获取<p>向量化结果列表。单条图文混合输入可能返回多个向量。</p>
 * @method void setData(array $Data) 设置<p>向量化结果列表。单条图文混合输入可能返回多个向量。</p>
 * @method integer getInputTokens() 获取<p>输入 Token 数，多模态场景含图像、视频折算的 Token。</p>
 * @method void setInputTokens(integer $InputTokens) 设置<p>输入 Token 数，多模态场景含图像、视频折算的 Token。</p>
 * @method integer getTotalTokens() 获取<p>总 Token 数。</p>
 * @method void setTotalTokens(integer $TotalTokens) 设置<p>总 Token 数。</p>
 * @method InputTokensDetailsObject getInputTokensDetails() 获取<p>输入 token 用量明细，按输入模态拆分，某模态无输入时对应字段为 0。</p>
 * @method void setInputTokensDetails(InputTokensDetailsObject $InputTokensDetails) 设置<p>输入 token 用量明细，按输入模态拆分，某模态无输入时对应字段为 0。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GenerateVLEmbeddingResponse extends AbstractModel
{
    /**
     * @var array <p>向量化结果列表。单条图文混合输入可能返回多个向量。</p>
     */
    public $Data;

    /**
     * @var integer <p>输入 Token 数，多模态场景含图像、视频折算的 Token。</p>
     */
    public $InputTokens;

    /**
     * @var integer <p>总 Token 数。</p>
     */
    public $TotalTokens;

    /**
     * @var InputTokensDetailsObject <p>输入 token 用量明细，按输入模态拆分，某模态无输入时对应字段为 0。</p>
     */
    public $InputTokensDetails;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $Data <p>向量化结果列表。单条图文混合输入可能返回多个向量。</p>
     * @param integer $InputTokens <p>输入 Token 数，多模态场景含图像、视频折算的 Token。</p>
     * @param integer $TotalTokens <p>总 Token 数。</p>
     * @param InputTokensDetailsObject $InputTokensDetails <p>输入 token 用量明细，按输入模态拆分，某模态无输入时对应字段为 0。</p>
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
        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = [];
            foreach ($param["Data"] as $key => $value){
                $obj = new EmbeddingObject();
                $obj->deserialize($value);
                array_push($this->Data, $obj);
            }
        }

        if (array_key_exists("InputTokens",$param) and $param["InputTokens"] !== null) {
            $this->InputTokens = $param["InputTokens"];
        }

        if (array_key_exists("TotalTokens",$param) and $param["TotalTokens"] !== null) {
            $this->TotalTokens = $param["TotalTokens"];
        }

        if (array_key_exists("InputTokensDetails",$param) and $param["InputTokensDetails"] !== null) {
            $this->InputTokensDetails = new InputTokensDetailsObject();
            $this->InputTokensDetails->deserialize($param["InputTokensDetails"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
