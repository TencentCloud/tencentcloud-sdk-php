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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SubmitHunyuan3DTask请求参数结构体
 *
 * @method string getModelVersion() 获取<p>指定模型特定版本号。默认使用系统当前所支持的3.1稳定版本</p><p>枚举值：</p><ul><li>3.1： 混元v3.1</li><li>3.6： 混元v3.6</li></ul>
 * @method void setModelVersion(string $ModelVersion) 设置<p>指定模型特定版本号。默认使用系统当前所支持的3.1稳定版本</p><p>枚举值：</p><ul><li>3.1： 混元v3.1</li><li>3.6： 混元v3.6</li></ul>
 * @method string getPrompt() 获取<p>文生 3D 的提示词</p><p>入参限制：最长 1024 utf-8 字符</p>
 * @method void setPrompt(string $Prompt) 设置<p>文生 3D 的提示词</p><p>入参限制：最长 1024 utf-8 字符</p>
 * @method string getImageUrl() 获取<p>图生 3D 的图片 URL（http/https）</p>
 * @method void setImageUrl(string $ImageUrl) 设置<p>图生 3D 的图片 URL（http/https）</p>
 * @method array getMultiViewImages() 获取<p>多视角图生 3D，至少 2 张，且必须包含 front 视角</p>
 * @method void setMultiViewImages(array $MultiViewImages) 设置<p>多视角图生 3D，至少 2 张，且必须包含 front 视角</p>
 * @method string getGenerateType() 获取<p>生成类型</p><p>枚举值：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）</li><li>Geometry： 只生成几何体（无纹理，输出速度更快）</li><li>Texture： 只生成纹理（需要传 MeshUrl）</li></ul><p>默认值：Normal</p>
 * @method void setGenerateType(string $GenerateType) 设置<p>生成类型</p><p>枚举值：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）</li><li>Geometry： 只生成几何体（无纹理，输出速度更快）</li><li>Texture： 只生成纹理（需要传 MeshUrl）</li></ul><p>默认值：Normal</p>
 * @method string getMeshUrl() 获取<p>已有 3D 模型的 URL（仅支持 .glb / .obj）。传了 MeshUrl → 强制 GenerateType=Texture（贴纹理场景）</p>
 * @method void setMeshUrl(string $MeshUrl) 设置<p>已有 3D 模型的 URL（仅支持 .glb / .obj）。传了 MeshUrl → 强制 GenerateType=Texture（贴纹理场景）</p>
 * @method boolean getEnablePBR() 获取<p>是否输出 PBR 材质</p><p>默认值：false</p>
 * @method void setEnablePBR(boolean $EnablePBR) 设置<p>是否输出 PBR 材质</p><p>默认值：false</p>
 * @method integer getFaceCount() 获取<p>面片数，范围 [3000, 1500000]。仅 Normal / Geometry 分支生效, 范围[1500001，2000000]区间仅3.6版本有效</p><p>取值范围：[3000, 2000000]</p><p>默认值：500000</p>
 * @method void setFaceCount(integer $FaceCount) 设置<p>面片数，范围 [3000, 1500000]。仅 Normal / Geometry 分支生效, 范围[1500001，2000000]区间仅3.6版本有效</p><p>取值范围：[3000, 2000000]</p><p>默认值：500000</p>
 * @method boolean getKeepUV() 获取<p>是否保留 UV 展开</p><p>默认值：false</p>
 * @method void setKeepUV(boolean $KeepUV) 设置<p>是否保留 UV 展开</p><p>默认值：false</p>
 * @method string getResultFormat() 获取<p>除默认返回的 obj + glb 外，附加输出的一种格式。当前仅支持 FBX</p>
 * @method void setResultFormat(string $ResultFormat) 设置<p>除默认返回的 obj + glb 外，附加输出的一种格式。当前仅支持 FBX</p>
 * @method integer getSeed() 获取<p>随机种子，同一 Seed 输入下结果可复现</p>
 * @method void setSeed(integer $Seed) 设置<p>随机种子，同一 Seed 输入下结果可复现</p>
 * @method string getStyle() 获取<p>风格控制词</p>
 * @method void setStyle(string $Style) 设置<p>风格控制词</p>
 * @method boolean getFaceStrictMode() 获取<p>是否按 FaceCount 强制生成。false 时模型按几何误差调整面数</p><p>仅 3.6 的 gen / geometry 模型支持；3.1 或 texture 传入会报错</p><p>默认值：false</p>
 * @method void setFaceStrictMode(boolean $FaceStrictMode) 设置<p>是否按 FaceCount 强制生成。false 时模型按几何误差调整面数</p><p>仅 3.6 的 gen / geometry 模型支持；3.1 或 texture 传入会报错</p><p>默认值：false</p>
 * @method boolean getSeamLess() 获取<p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
 * @method void setSeamLess(boolean $SeamLess) 设置<p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
 * @method string getTexRes() 获取<p>纹理贴图分辨率</p><p>枚举值：</p><ul><li>2k： 2K</li><li>4k： 4K</li><li>8k： 8K</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：4k</p>
 * @method void setTexRes(string $TexRes) 设置<p>纹理贴图分辨率</p><p>枚举值：</p><ul><li>2k： 2K</li><li>4k： 4K</li><li>8k： 8K</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：4k</p>
 * @method string getTexFmt() 获取<p>纹理贴图格式</p><p>枚举值：</p><ul><li>png： PNG</li><li>jpeg： JPEG</li><li>jpg： JPG</li><li>webp： WebP</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：jpeg</p>
 * @method void setTexFmt(string $TexFmt) 设置<p>纹理贴图格式</p><p>枚举值：</p><ul><li>png： PNG</li><li>jpeg： JPEG</li><li>jpg： JPG</li><li>webp： WebP</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：jpeg</p>
 * @method boolean getBakeLighting() 获取<p>是否将输入图中的光照效果烘焙到贴图。开启后贴图保留原图光影；关闭时去除光照，生成固有色贴图</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
 * @method void setBakeLighting(boolean $BakeLighting) 设置<p>是否将输入图中的光照效果烘焙到贴图。开启后贴图保留原图光影；关闭时去除光照，生成固有色贴图</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
 * @method float getAoStrength() 获取<p>AO（环境光遮蔽）强度</p><p>取值范围：[0, 1]</p><p>仅 3.6 的 views2gen（Normal）与 views2texture 支持；其他模型传入会报错，Geometry 传入后忽略</p><p>默认值：0</p>
 * @method void setAoStrength(float $AoStrength) 设置<p>AO（环境光遮蔽）强度</p><p>取值范围：[0, 1]</p><p>仅 3.6 的 views2gen（Normal）与 views2texture 支持；其他模型传入会报错，Geometry 传入后忽略</p><p>默认值：0</p>
 * @method boolean getAddRma() 获取<p>是否额外输出 RMA 贴图</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p><p>默认值：false</p>
 * @method void setAddRma(boolean $AddRma) 设置<p>是否额外输出 RMA 贴图</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p><p>默认值：false</p>
 * @method string getFootnote() 获取<p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p>
 * @method void setFootnote(string $Footnote) 设置<p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p>
 * @method AigcStoreCosParam getStoreCosParam() 获取<p>客户自己申请创建的COS存储桶</p>
 * @method void setStoreCosParam(AigcStoreCosParam $StoreCosParam) 设置<p>客户自己申请创建的COS存储桶</p>
 */
class SubmitHunyuan3DTaskRequest extends AbstractModel
{
    /**
     * @var string <p>指定模型特定版本号。默认使用系统当前所支持的3.1稳定版本</p><p>枚举值：</p><ul><li>3.1： 混元v3.1</li><li>3.6： 混元v3.6</li></ul>
     */
    public $ModelVersion;

    /**
     * @var string <p>文生 3D 的提示词</p><p>入参限制：最长 1024 utf-8 字符</p>
     */
    public $Prompt;

    /**
     * @var string <p>图生 3D 的图片 URL（http/https）</p>
     */
    public $ImageUrl;

    /**
     * @var array <p>多视角图生 3D，至少 2 张，且必须包含 front 视角</p>
     */
    public $MultiViewImages;

    /**
     * @var string <p>生成类型</p><p>枚举值：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）</li><li>Geometry： 只生成几何体（无纹理，输出速度更快）</li><li>Texture： 只生成纹理（需要传 MeshUrl）</li></ul><p>默认值：Normal</p>
     */
    public $GenerateType;

    /**
     * @var string <p>已有 3D 模型的 URL（仅支持 .glb / .obj）。传了 MeshUrl → 强制 GenerateType=Texture（贴纹理场景）</p>
     */
    public $MeshUrl;

    /**
     * @var boolean <p>是否输出 PBR 材质</p><p>默认值：false</p>
     */
    public $EnablePBR;

    /**
     * @var integer <p>面片数，范围 [3000, 1500000]。仅 Normal / Geometry 分支生效, 范围[1500001，2000000]区间仅3.6版本有效</p><p>取值范围：[3000, 2000000]</p><p>默认值：500000</p>
     */
    public $FaceCount;

    /**
     * @var boolean <p>是否保留 UV 展开</p><p>默认值：false</p>
     */
    public $KeepUV;

    /**
     * @var string <p>除默认返回的 obj + glb 外，附加输出的一种格式。当前仅支持 FBX</p>
     */
    public $ResultFormat;

    /**
     * @var integer <p>随机种子，同一 Seed 输入下结果可复现</p>
     */
    public $Seed;

    /**
     * @var string <p>风格控制词</p>
     */
    public $Style;

    /**
     * @var boolean <p>是否按 FaceCount 强制生成。false 时模型按几何误差调整面数</p><p>仅 3.6 的 gen / geometry 模型支持；3.1 或 texture 传入会报错</p><p>默认值：false</p>
     */
    public $FaceStrictMode;

    /**
     * @var boolean <p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
     */
    public $SeamLess;

    /**
     * @var string <p>纹理贴图分辨率</p><p>枚举值：</p><ul><li>2k： 2K</li><li>4k： 4K</li><li>8k： 8K</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：4k</p>
     */
    public $TexRes;

    /**
     * @var string <p>纹理贴图格式</p><p>枚举值：</p><ul><li>png： PNG</li><li>jpeg： JPEG</li><li>jpg： JPG</li><li>webp： WebP</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：jpeg</p>
     */
    public $TexFmt;

    /**
     * @var boolean <p>是否将输入图中的光照效果烘焙到贴图。开启后贴图保留原图光影；关闭时去除光照，生成固有色贴图</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
     */
    public $BakeLighting;

    /**
     * @var float <p>AO（环境光遮蔽）强度</p><p>取值范围：[0, 1]</p><p>仅 3.6 的 views2gen（Normal）与 views2texture 支持；其他模型传入会报错，Geometry 传入后忽略</p><p>默认值：0</p>
     */
    public $AoStrength;

    /**
     * @var boolean <p>是否额外输出 RMA 贴图</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p><p>默认值：false</p>
     */
    public $AddRma;

    /**
     * @var string <p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p>
     */
    public $Footnote;

    /**
     * @var AigcStoreCosParam <p>客户自己申请创建的COS存储桶</p>
     */
    public $StoreCosParam;

    /**
     * @param string $ModelVersion <p>指定模型特定版本号。默认使用系统当前所支持的3.1稳定版本</p><p>枚举值：</p><ul><li>3.1： 混元v3.1</li><li>3.6： 混元v3.6</li></ul>
     * @param string $Prompt <p>文生 3D 的提示词</p><p>入参限制：最长 1024 utf-8 字符</p>
     * @param string $ImageUrl <p>图生 3D 的图片 URL（http/https）</p>
     * @param array $MultiViewImages <p>多视角图生 3D，至少 2 张，且必须包含 front 视角</p>
     * @param string $GenerateType <p>生成类型</p><p>枚举值：</p><ul><li>Normal： 生成完整 3D 资产（几何 + 纹理）</li><li>Geometry： 只生成几何体（无纹理，输出速度更快）</li><li>Texture： 只生成纹理（需要传 MeshUrl）</li></ul><p>默认值：Normal</p>
     * @param string $MeshUrl <p>已有 3D 模型的 URL（仅支持 .glb / .obj）。传了 MeshUrl → 强制 GenerateType=Texture（贴纹理场景）</p>
     * @param boolean $EnablePBR <p>是否输出 PBR 材质</p><p>默认值：false</p>
     * @param integer $FaceCount <p>面片数，范围 [3000, 1500000]。仅 Normal / Geometry 分支生效, 范围[1500001，2000000]区间仅3.6版本有效</p><p>取值范围：[3000, 2000000]</p><p>默认值：500000</p>
     * @param boolean $KeepUV <p>是否保留 UV 展开</p><p>默认值：false</p>
     * @param string $ResultFormat <p>除默认返回的 obj + glb 外，附加输出的一种格式。当前仅支持 FBX</p>
     * @param integer $Seed <p>随机种子，同一 Seed 输入下结果可复现</p>
     * @param string $Style <p>风格控制词</p>
     * @param boolean $FaceStrictMode <p>是否按 FaceCount 强制生成。false 时模型按几何误差调整面数</p><p>仅 3.6 的 gen / geometry 模型支持；3.1 或 texture 传入会报错</p><p>默认值：false</p>
     * @param boolean $SeamLess <p>纹理贴图偏好：true 优先减少接缝，false 优先保留细节</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
     * @param string $TexRes <p>纹理贴图分辨率</p><p>枚举值：</p><ul><li>2k： 2K</li><li>4k： 4K</li><li>8k： 8K</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：4k</p>
     * @param string $TexFmt <p>纹理贴图格式</p><p>枚举值：</p><ul><li>png： PNG</li><li>jpeg： JPEG</li><li>jpg： JPG</li><li>webp： WebP</li></ul><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：jpeg</p>
     * @param boolean $BakeLighting <p>是否将输入图中的光照效果烘焙到贴图。开启后贴图保留原图光影；关闭时去除光照，生成固有色贴图</p><p>仅 3.6 的 gen / texture 模型支持；3.1 传入会报错，Geometry 传入后忽略</p><p>默认值：false</p>
     * @param float $AoStrength <p>AO（环境光遮蔽）强度</p><p>取值范围：[0, 1]</p><p>仅 3.6 的 views2gen（Normal）与 views2texture 支持；其他模型传入会报错，Geometry 传入后忽略</p><p>默认值：0</p>
     * @param boolean $AddRma <p>是否额外输出 RMA 贴图</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p><p>默认值：false</p>
     * @param string $Footnote <p>业务自定义水印内容，生成在图片右下角。去除换行与空格后最多 16 个字符</p><p>仅 3.6 的 image2texture / views2texture 支持；其他模型传入会报错</p>
     * @param AigcStoreCosParam $StoreCosParam <p>客户自己申请创建的COS存储桶</p>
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
        if (array_key_exists("ModelVersion",$param) and $param["ModelVersion"] !== null) {
            $this->ModelVersion = $param["ModelVersion"];
        }

        if (array_key_exists("Prompt",$param) and $param["Prompt"] !== null) {
            $this->Prompt = $param["Prompt"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = $param["ImageUrl"];
        }

        if (array_key_exists("MultiViewImages",$param) and $param["MultiViewImages"] !== null) {
            $this->MultiViewImages = [];
            foreach ($param["MultiViewImages"] as $key => $value){
                $obj = new ViewImage();
                $obj->deserialize($value);
                array_push($this->MultiViewImages, $obj);
            }
        }

        if (array_key_exists("GenerateType",$param) and $param["GenerateType"] !== null) {
            $this->GenerateType = $param["GenerateType"];
        }

        if (array_key_exists("MeshUrl",$param) and $param["MeshUrl"] !== null) {
            $this->MeshUrl = $param["MeshUrl"];
        }

        if (array_key_exists("EnablePBR",$param) and $param["EnablePBR"] !== null) {
            $this->EnablePBR = $param["EnablePBR"];
        }

        if (array_key_exists("FaceCount",$param) and $param["FaceCount"] !== null) {
            $this->FaceCount = $param["FaceCount"];
        }

        if (array_key_exists("KeepUV",$param) and $param["KeepUV"] !== null) {
            $this->KeepUV = $param["KeepUV"];
        }

        if (array_key_exists("ResultFormat",$param) and $param["ResultFormat"] !== null) {
            $this->ResultFormat = $param["ResultFormat"];
        }

        if (array_key_exists("Seed",$param) and $param["Seed"] !== null) {
            $this->Seed = $param["Seed"];
        }

        if (array_key_exists("Style",$param) and $param["Style"] !== null) {
            $this->Style = $param["Style"];
        }

        if (array_key_exists("FaceStrictMode",$param) and $param["FaceStrictMode"] !== null) {
            $this->FaceStrictMode = $param["FaceStrictMode"];
        }

        if (array_key_exists("SeamLess",$param) and $param["SeamLess"] !== null) {
            $this->SeamLess = $param["SeamLess"];
        }

        if (array_key_exists("TexRes",$param) and $param["TexRes"] !== null) {
            $this->TexRes = $param["TexRes"];
        }

        if (array_key_exists("TexFmt",$param) and $param["TexFmt"] !== null) {
            $this->TexFmt = $param["TexFmt"];
        }

        if (array_key_exists("BakeLighting",$param) and $param["BakeLighting"] !== null) {
            $this->BakeLighting = $param["BakeLighting"];
        }

        if (array_key_exists("AoStrength",$param) and $param["AoStrength"] !== null) {
            $this->AoStrength = $param["AoStrength"];
        }

        if (array_key_exists("AddRma",$param) and $param["AddRma"] !== null) {
            $this->AddRma = $param["AddRma"];
        }

        if (array_key_exists("Footnote",$param) and $param["Footnote"] !== null) {
            $this->Footnote = $param["Footnote"];
        }

        if (array_key_exists("StoreCosParam",$param) and $param["StoreCosParam"] !== null) {
            $this->StoreCosParam = new AigcStoreCosParam();
            $this->StoreCosParam->deserialize($param["StoreCosParam"]);
        }
    }
}
