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
namespace TencentCloud\Kms\V20190118\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetParametersForImport返回参数结构体
 *
 * @method string getKeyId() 获取<p>CMK的唯一标识，用于指定目标导入密钥材料的CMK。</p>
 * @method void setKeyId(string $KeyId) 设置<p>CMK的唯一标识，用于指定目标导入密钥材料的CMK。</p>
 * @method string getImportToken() 获取<p>导入密钥材料需要的token，用于作为 ImportKeyMaterial 的参数。</p>
 * @method void setImportToken(string $ImportToken) 设置<p>导入密钥材料需要的token，用于作为 ImportKeyMaterial 的参数。</p>
 * @method string getPublicKey() 获取<p>用于加密密钥材料的RSA公钥，base64编码。使用PublicKey base64解码后的公钥将导入密钥进行加密后作为 ImportKeyMaterial 的参数。</p>
 * @method void setPublicKey(string $PublicKey) 设置<p>用于加密密钥材料的RSA公钥，base64编码。使用PublicKey base64解码后的公钥将导入密钥进行加密后作为 ImportKeyMaterial 的参数。</p>
 * @method integer getParametersValidTo() 获取<p>该导出token和公钥的有效期，超过该时间后无法导入，需要重新调用GetParametersForImport获取。</p>
 * @method void setParametersValidTo(integer $ParametersValidTo) 设置<p>该导出token和公钥的有效期，超过该时间后无法导入，需要重新调用GetParametersForImport获取。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GetParametersForImportResponse extends AbstractModel
{
    /**
     * @var string <p>CMK的唯一标识，用于指定目标导入密钥材料的CMK。</p>
     */
    public $KeyId;

    /**
     * @var string <p>导入密钥材料需要的token，用于作为 ImportKeyMaterial 的参数。</p>
     */
    public $ImportToken;

    /**
     * @var string <p>用于加密密钥材料的RSA公钥，base64编码。使用PublicKey base64解码后的公钥将导入密钥进行加密后作为 ImportKeyMaterial 的参数。</p>
     */
    public $PublicKey;

    /**
     * @var integer <p>该导出token和公钥的有效期，超过该时间后无法导入，需要重新调用GetParametersForImport获取。</p>
     */
    public $ParametersValidTo;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $KeyId <p>CMK的唯一标识，用于指定目标导入密钥材料的CMK。</p>
     * @param string $ImportToken <p>导入密钥材料需要的token，用于作为 ImportKeyMaterial 的参数。</p>
     * @param string $PublicKey <p>用于加密密钥材料的RSA公钥，base64编码。使用PublicKey base64解码后的公钥将导入密钥进行加密后作为 ImportKeyMaterial 的参数。</p>
     * @param integer $ParametersValidTo <p>该导出token和公钥的有效期，超过该时间后无法导入，需要重新调用GetParametersForImport获取。</p>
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
        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("ImportToken",$param) and $param["ImportToken"] !== null) {
            $this->ImportToken = $param["ImportToken"];
        }

        if (array_key_exists("PublicKey",$param) and $param["PublicKey"] !== null) {
            $this->PublicKey = $param["PublicKey"];
        }

        if (array_key_exists("ParametersValidTo",$param) and $param["ParametersValidTo"] !== null) {
            $this->ParametersValidTo = $param["ParametersValidTo"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
